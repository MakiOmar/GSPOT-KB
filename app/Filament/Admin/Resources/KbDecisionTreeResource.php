<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbDecisionTreeResource\Pages;
use App\Models\KbArticle;
use App\Models\KbDecisionTree;
use App\Support\KbDecisionTreeForm;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KbDecisionTreeResource extends Resource
{
    protected static ?string $model = KbDecisionTree::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|\UnitEnum|null $navigationGroup = 'القوالب والبحث';

    protected static ?string $navigationLabel = 'أشجار القرار';

    protected static ?string $modelLabel = 'شجرة قرار';

    protected static ?string $pluralModelLabel = 'أشجار القرار';

    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        return auth()->user()?->canManageKb() ?? false;
    }

    public static function canCreate(): bool
    {
        return static::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('article_id')
                ->label('المقال')
                ->relationship('article', 'code')
                ->getOptionLabelFromRecordUsing(fn (KbArticle $record): string => $record->code.' — '.$record->title)
                ->searchable(['code', 'title'])
                ->preload()
                ->required(),
            TextInput::make('name')
                ->label('الاسم')
                ->helperText('للإدارة فقط، لا يظهر للموظف.')
                ->required()
                ->maxLength(255),
            Repeater::make('tree_nodes')
                ->label('خطوات الشجرة')
                ->belowLabel('الخطوة الأولى هي التي يبدأ منها الموظف. أضف كل الأسئلة والنتائج أولاً، ثم اختر لكل إجابة «الخطوة التالية».')
                ->schema([
                    Hidden::make('id')
                        ->default(fn (): string => KbDecisionTreeForm::newId()),
                    ToggleButtons::make('type')
                        ->label('نوع الخطوة')
                        ->options([
                            KbDecisionTreeForm::TYPE_QUESTION => 'سؤال',
                            KbDecisionTreeForm::TYPE_RESULT => 'نتيجة نهائية',
                        ])
                        ->icons([
                            KbDecisionTreeForm::TYPE_QUESTION => Heroicon::OutlinedQuestionMarkCircle,
                            KbDecisionTreeForm::TYPE_RESULT => Heroicon::OutlinedCheckCircle,
                        ])
                        ->colors([
                            KbDecisionTreeForm::TYPE_QUESTION => 'info',
                            KbDecisionTreeForm::TYPE_RESULT => 'success',
                        ])
                        ->default(KbDecisionTreeForm::TYPE_QUESTION)
                        ->inline()
                        ->required()
                        ->live(),
                    Textarea::make('question')
                        ->label('السؤال')
                        ->placeholder('مثال: هل الشحنة خرجت مع شركة الشحن؟')
                        ->rows(2)
                        ->required()
                        ->live(onBlur: true)
                        ->visible(fn (Get $get): bool => $get('type') !== KbDecisionTreeForm::TYPE_RESULT),
                    Repeater::make('options')
                        ->label('الإجابات')
                        ->schema([
                            TextInput::make('label')
                                ->label('نص الإجابة')
                                ->placeholder('مثال: نعم')
                                ->required(),
                            Select::make('next')
                                ->label('الخطوة التالية')
                                ->options(fn (Get $get): array => static::nextStepOptions(
                                    $get('../../../../tree_nodes') ?? [],
                                    $get('../../id'),
                                ))
                                ->required(),
                        ])
                        ->table([
                            TableColumn::make('نص الإجابة'),
                            TableColumn::make('الخطوة التالية'),
                        ])
                        ->defaultItems(2)
                        ->minItems(1)
                        ->addActionLabel('إضافة إجابة')
                        ->reorderable(false)
                        ->visible(fn (Get $get): bool => $get('type') !== KbDecisionTreeForm::TYPE_RESULT),
                    Textarea::make('result')
                        ->label('النتيجة (ما يفعله الموظف)')
                        ->placeholder('مثال: يمكن إلغاء الأوردر وفق الإجراء المعتمد.')
                        ->rows(2)
                        ->required()
                        ->live(onBlur: true)
                        ->visible(fn (Get $get): bool => $get('type') === KbDecisionTreeForm::TYPE_RESULT),
                ])
                ->itemLabel(fn (array $state, ?int $index): string => 'الخطوة '.(($index ?? 0) + 1).' — '.KbDecisionTreeForm::stepLabel($state))
                ->defaultItems(1)
                ->minItems(1)
                ->addActionLabel('إضافة خطوة')
                ->collapsible()
                ->columnSpanFull(),
            Toggle::make('is_active')
                ->label('نشط')
                ->default(true),
        ]);
    }

    /**
     * @param  array<array-key, mixed>  $steps
     * @return array<string, string>
     */
    public static function nextStepOptions(array $steps, ?string $currentId): array
    {
        $options = [];

        foreach (array_values(array_filter($steps, 'is_array')) as $index => $step) {
            $id = $step['id'] ?? null;

            if (blank($id) || $id === $currentId) {
                continue;
            }

            $options[(string) $id] = 'الخطوة '.($index + 1).' — '.KbDecisionTreeForm::stepLabel($step);
        }

        return $options;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function mutateStepsForStorage(array $data): array
    {
        $data['nodes'] = KbDecisionTreeForm::toStorage($data['tree_nodes'] ?? []);
        unset($data['tree_nodes']);

        $errors = KbDecisionTreeForm::errors($data['nodes']);

        if ($errors !== []) {
            Notification::make()
                ->title('لا يمكن حفظ الشجرة')
                ->body(implode("\n", $errors))
                ->danger()
                ->persistent()
                ->send();

            throw new Halt;
        }

        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('الاسم')->searchable(),
                TextColumn::make('article.code')->label('المقال'),
                TextColumn::make('steps_count')
                    ->label('عدد الخطوات')
                    ->state(fn (KbDecisionTree $record): int => count(KbDecisionTreeForm::storedNodes($record->nodes))),
                IconColumn::make('is_active')->label('نشط')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKbDecisionTrees::route('/'),
            'create' => Pages\CreateKbDecisionTree::route('/create'),
            'edit' => Pages\EditKbDecisionTree::route('/{record}/edit'),
        ];
    }
}
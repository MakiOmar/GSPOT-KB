<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbArticleResource\Pages;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Services\KbArticleCodeGenerator;
use App\Services\KbArticleVersionService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class KbArticleResource extends Resource
{
    protected static ?string $model = KbArticle::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'المحتوى';

    protected static ?string $navigationLabel = 'المقالات';

    protected static ?string $modelLabel = 'مقال';

    protected static ?string $pluralModelLabel = 'المقالات';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 2;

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

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasAnyRole(['admin', 'manager']) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('البيانات الأساسية')
                ->schema([
                    TextInput::make('code')
                        ->label('الكود')
                        ->disabled()
                        ->placeholder('يُولَّد عند اختيار التصنيف')
                        ->maxLength(50),
                    Select::make('category_id')
                        ->label('التصنيف')
                        ->relationship('category', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, ?KbArticle $record): void {
                            if ($record?->exists) {
                                return;
                            }

                            if (blank($state)) {
                                $set('code', null);

                                return;
                            }

                            $set('code', app(KbArticleCodeGenerator::class)->nextForCategoryId((int) $state));
                        }),
                    TextInput::make('title')
                        ->label('العنوان')
                        ->required()
                        ->maxLength(500)
                        ->columnSpanFull(),
                    TextInput::make('title_en_search')
                        ->label('عنوان البحث (EN)')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label('الوصف')
                        ->rows(4)
                        ->columnSpanFull(),
                    Textarea::make('symptoms')
                        ->label('الأعراض')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('الخطوات والتصعيد')
                ->schema([
                    Repeater::make('steps')
                        ->label('الخطوات')
                        ->schema([
                            TextInput::make('title')->label('عنوان الخطوة')->required(),
                            Textarea::make('body')->label('المحتوى')->rows(4)->required(),
                        ])
                        ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null) ? $state['title'] : 'خطوة جديدة')
                        ->addActionLabel('إضافة إلى الخطوات')
                        ->deletable()
                        ->reorderable()
                        ->collapsible()
                        ->collapsed()
                        ->extraAttributes([
                            // Accordion: opening one step collapses the others.
                            'x-on:click.capture' => "\$nextTick(() => { const li = \$event.target.closest('.fi-fo-repeater-item'); if (! li || \$event.target.closest('.fi-fo-repeater-item-content') || Alpine.\$data(li).isCollapsed) return; \$el.querySelectorAll('.fi-fo-repeater-item').forEach((other) => { if (other !== li) Alpine.\$data(other).isCollapsed = true }) })",
                        ])
                        ->columnSpanFull(),
                    Fieldset::make('التصعيد')
                        ->statePath('escalation')
                        ->schema([
                            Textarea::make('when')->label('متى يتم التصعيد')->rows(3)->columnSpanFull(),
                            Select::make('category')
                                ->label('فئة التصعيد')
                                ->options(\App\Support\EscalationCategory::labels())
                                ->required()
                                ->native(false),
                            TextInput::make('department')->label('القسم')->maxLength(100),
                            Textarea::make('instructions')->label('تعليمات التصعيد')->rows(4)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->columnSpanFull(),
                    Textarea::make('approved_reply')
                        ->label('الرد المعتمد')
                        ->rows(4)
                        ->columnSpanFull(),
                    Textarea::make('internal_notes')
                        ->label('ملاحظات داخلية (للموظفين فقط)')
                        ->rows(3)
                        ->columnSpanFull(),
                    TextInput::make('responsible_dept')
                        ->label('القسم المسؤول')
                        ->maxLength(100),
                ]),
            Section::make('النشر والإعدادات')
                ->schema([
                    Select::make('status')
                        ->label('الحالة')
                        ->options([
                            KbArticle::STATUS_DRAFT => 'مسودة',
                            KbArticle::STATUS_PENDING => 'بانتظار الاعتماد',
                            KbArticle::STATUS_PUBLISHED => 'منشور',
                            KbArticle::STATUS_ARCHIVED => 'مؤرشف',
                        ])
                        ->required()
                        ->default(KbArticle::STATUS_DRAFT),
                    Toggle::make('featured')->label('مميز'),
                    Toggle::make('customer_safe')->label('آمن للعميل'),
                    Toggle::make('must_read')->label('يجب قراءته'),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('الكود')->searchable()->sortable(),
                TextColumn::make('title')->label('العنوان')->searchable()->limit(40),
                TextColumn::make('category.name')->label('التصنيف')->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        KbArticle::STATUS_DRAFT => 'مسودة',
                        KbArticle::STATUS_PENDING => 'بانتظار الاعتماد',
                        KbArticle::STATUS_PUBLISHED => 'منشور',
                        KbArticle::STATUS_ARCHIVED => 'مؤرشف',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        KbArticle::STATUS_PUBLISHED => 'success',
                        KbArticle::STATUS_PENDING => 'warning',
                        KbArticle::STATUS_ARCHIVED => 'gray',
                        default => 'info',
                    }),
                IconColumn::make('featured')->label('مميز')->boolean(),
                TextColumn::make('updated_at')->label('آخر تحديث')->dateTime('Y-m-d H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        KbArticle::STATUS_DRAFT => 'مسودة',
                        KbArticle::STATUS_PENDING => 'بانتظار الاعتماد',
                        KbArticle::STATUS_PUBLISHED => 'منشور',
                        KbArticle::STATUS_ARCHIVED => 'مؤرشف',
                    ]),
                SelectFilter::make('category_id')
                    ->label('التصنيف')
                    ->options(fn (): array => KbCategory::query()->orderBy('name')->pluck('name', 'id')->all()),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('اعتماد')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (KbArticle $record): bool => $record->status === KbArticle::STATUS_PENDING
                        && (auth()->user()?->canApproveKb() ?? false))
                    ->action(function (KbArticle $record): void {
                        $record->update([
                            'status' => KbArticle::STATUS_PUBLISHED,
                            'published_at' => now(),
                            'updated_by' => Auth::id(),
                        ]);
                        app(KbArticleVersionService::class)->snapshotIfPublished($record, 'approve');

                        Notification::make()
                            ->title('تم اعتماد المقال ونشره')
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('code');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKbArticles::route('/'),
            'create' => Pages\CreateKbArticle::route('/create'),
            'edit' => Pages\EditKbArticle::route('/{record}/edit'),
        ];
    }
}

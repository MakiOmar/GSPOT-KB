<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbReplyTemplateResource\Pages;
use App\Models\KbReplyTemplate;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KbReplyTemplateResource extends Resource
{
    protected static ?string $model = KbReplyTemplate::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'القوالب والبحث';

    protected static ?string $navigationLabel = 'قوالب الرد';

    protected static ?string $modelLabel = 'قالب رد';

    protected static ?string $pluralModelLabel = 'قوالب الرد';

    protected static ?int $navigationSort = 3;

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
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('name')
                ->label('الاسم')
                ->maxLength(255),
            TextInput::make('channel')
                ->label('القناة')
                ->maxLength(50)
                ->default('whatsapp'),
            Textarea::make('body')
                ->label('نص الرد')
                ->required()
                ->rows(6)
                ->columnSpanFull(),
            Toggle::make('is_active')
                ->label('نشط')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('article.code')->label('كود المقال')->searchable(),
                TextColumn::make('name')->label('الاسم'),
                TextColumn::make('channel')->label('القناة'),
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
            'index' => Pages\ListKbReplyTemplates::route('/'),
            'create' => Pages\CreateKbReplyTemplate::route('/create'),
            'edit' => Pages\EditKbReplyTemplate::route('/{record}/edit'),
        ];
    }
}
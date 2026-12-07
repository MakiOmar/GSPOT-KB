<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbSynonymResource\Pages;
use App\Models\KbSynonym;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KbSynonymResource extends Resource
{
    protected static ?string $model = KbSynonym::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'القوالب والبحث';

    protected static ?string $navigationLabel = 'المرادفات';

    protected static ?string $modelLabel = 'مرادف';

    protected static ?string $pluralModelLabel = 'المرادفات';

    protected static ?int $navigationSort = 5;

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
            TextInput::make('term')
                ->label('المصطلح')
                ->required()
                ->maxLength(255),
            TagsInput::make('aliases')
                ->label('المرادفات')
                ->placeholder('أضف مرادفاً')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('term')->label('المصطلح')->searchable(),
                TextColumn::make('aliases')
                    ->label('المرادفات')
                    ->badge(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKbSynonyms::route('/'),
            'create' => Pages\CreateKbSynonym::route('/create'),
            'edit' => Pages\EditKbSynonym::route('/{record}/edit'),
        ];
    }
}
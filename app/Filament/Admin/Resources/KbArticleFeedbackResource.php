<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbArticleFeedbackResource\Pages;
use App\Models\KbArticleFeedback;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KbArticleFeedbackResource extends Resource
{
    protected static ?string $model = KbArticleFeedback::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHandThumbUp;

    protected static string|\UnitEnum|null $navigationGroup = 'التقارير';

    protected static ?string $navigationLabel = 'تقييم المقالات';

    protected static ?string $modelLabel = 'تقييم';

    protected static ?string $pluralModelLabel = 'تقييمات المقالات';

    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return auth()->user()?->canViewAnalytics() ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('التاريخ')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('article.code')->label('المقال'),
                TextColumn::make('user.name')->label('الموظف'),
                IconColumn::make('is_helpful')->label('مفيد؟')->boolean(),
                TextColumn::make('note')->label('ملاحظة')->limit(50),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKbArticleFeedback::route('/'),
        ];
    }
}
<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\KbSearchLogResource\Pages;
use App\Models\KbSearchLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class KbSearchLogResource extends Resource
{
    protected static ?string $model = KbSearchLog::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|\UnitEnum|null $navigationGroup = 'التقارير';

    protected static ?string $navigationLabel = 'سجل البحث';

    protected static ?string $modelLabel = 'بحث';

    protected static ?string $pluralModelLabel = 'سجلات البحث';

    protected static ?int $navigationSort = 1;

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
                TextColumn::make('user.name')->label('المستخدم'),
                TextColumn::make('query')->label('الاستعلام')->searchable(),
                TextColumn::make('hit_count')->label('النتائج')
                    ->badge()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'success'),
                TextColumn::make('topArticle.code')->label('أول نتيجة'),
            ])
            ->filters([
                TernaryFilter::make('zero_results')
                    ->label('بدون نتائج فقط')
                    ->queries(
                        true: fn ($query) => $query->where('hit_count', 0),
                        false: fn ($query) => $query->where('hit_count', '>', 0),
                        blank: fn ($query) => $query,
                    ),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKbSearchLogs::route('/'),
        ];
    }
}
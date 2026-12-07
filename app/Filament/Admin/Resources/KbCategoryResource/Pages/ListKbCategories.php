<?php

namespace App\Filament\Admin\Resources\KbCategoryResource\Pages;

use App\Filament\Admin\Resources\KbCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKbCategories extends ListRecords
{
    protected static string $resource = KbCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('إضافة تصنيف'),
        ];
    }
}
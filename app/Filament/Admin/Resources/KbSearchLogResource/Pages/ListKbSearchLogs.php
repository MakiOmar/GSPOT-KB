<?php

namespace App\Filament\Admin\Resources\KbSearchLogResource\Pages;

use App\Filament\Admin\Resources\KbSearchLogResource;
use Filament\Resources\Pages\ListRecords;

class ListKbSearchLogs extends ListRecords
{
    protected static string $resource = KbSearchLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
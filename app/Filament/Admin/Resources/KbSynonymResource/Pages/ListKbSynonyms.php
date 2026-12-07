<?php

namespace App\Filament\Admin\Resources\KbSynonymResource\Pages;

use App\Filament\Admin\Resources\KbSynonymResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKbSynonyms extends ListRecords
{
    protected static string $resource = KbSynonymResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('مرادف جديد')];
    }
}
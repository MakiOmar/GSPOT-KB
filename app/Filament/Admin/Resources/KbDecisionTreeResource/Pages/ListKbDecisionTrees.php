<?php

namespace App\Filament\Admin\Resources\KbDecisionTreeResource\Pages;

use App\Filament\Admin\Resources\KbDecisionTreeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKbDecisionTrees extends ListRecords
{
    protected static string $resource = KbDecisionTreeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('شجرة جديدة')];
    }
}
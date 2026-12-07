<?php

namespace App\Filament\Admin\Resources\KbSynonymResource\Pages;

use App\Filament\Admin\Resources\KbSynonymResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKbSynonym extends EditRecord
{
    protected static string $resource = KbSynonymResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
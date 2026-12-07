<?php

namespace App\Filament\Admin\Resources\KbReplyTemplateResource\Pages;

use App\Filament\Admin\Resources\KbReplyTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKbReplyTemplate extends EditRecord
{
    protected static string $resource = KbReplyTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
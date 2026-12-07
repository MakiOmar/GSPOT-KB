<?php

namespace App\Filament\Admin\Resources\KbReplyTemplateResource\Pages;

use App\Filament\Admin\Resources\KbReplyTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKbReplyTemplates extends ListRecords
{
    protected static string $resource = KbReplyTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('قالب جديد')];
    }
}
<?php

namespace App\Filament\Admin\Resources\KbArticleFeedbackResource\Pages;

use App\Filament\Admin\Resources\KbArticleFeedbackResource;
use Filament\Resources\Pages\ListRecords;

class ListKbArticleFeedback extends ListRecords
{
    protected static string $resource = KbArticleFeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
<?php

namespace App\Filament\Admin\Resources\KbDecisionTreeResource\Pages;

use App\Filament\Admin\Resources\KbDecisionTreeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKbDecisionTree extends CreateRecord
{
    protected static string $resource = KbDecisionTreeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return KbDecisionTreeResource::mutateStepsForStorage($data);
    }
}

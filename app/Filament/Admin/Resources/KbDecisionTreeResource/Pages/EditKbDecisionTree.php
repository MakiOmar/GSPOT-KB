<?php

namespace App\Filament\Admin\Resources\KbDecisionTreeResource\Pages;

use App\Filament\Admin\Resources\KbDecisionTreeResource;
use App\Support\KbDecisionTreeForm;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\View\View;

class EditKbDecisionTree extends EditRecord
{
    protected static string $resource = KbDecisionTreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('معاينة')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->modalHeading('معاينة مسارات الشجرة')
                ->modalDescription('كل سؤال، وتحته إجاباته، وتحت كل إجابة ما يحدث بعدها.')
                ->modalContent(fn (): View => view('filament.admin.decision-tree-preview', [
                    'outline' => KbDecisionTreeForm::outline(KbDecisionTreeForm::toStorage($this->data['tree_nodes'] ?? [])),
                ]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('إغلاق'),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['tree_nodes'] = KbDecisionTreeForm::toForm($data['nodes'] ?? []);
        unset($data['nodes']);

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return KbDecisionTreeResource::mutateStepsForStorage($data);
    }
}

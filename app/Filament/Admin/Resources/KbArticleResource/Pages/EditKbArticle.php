<?php

namespace App\Filament\Admin\Resources\KbArticleResource\Pages;

use App\Filament\Admin\Resources\KbArticleResource;
use App\Models\KbArticle;
use App\Services\KbArticleVersionService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditKbArticle extends EditRecord
{
    protected static string $resource = KbArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['code']);

        $data['updated_by'] = Auth::id();

        if (($data['status'] ?? null) === KbArticle::STATUS_PUBLISHED) {
            $data['published_at'] = $this->record->published_at ?? now();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Agents may review the updated article again.
        $this->getRecord()->feedback()->delete();

        app(KbArticleVersionService::class)->snapshotIfPublished($this->getRecord(), 'save');
    }
}

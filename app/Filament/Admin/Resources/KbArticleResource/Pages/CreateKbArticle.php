<?php

namespace App\Filament\Admin\Resources\KbArticleResource\Pages;

use App\Filament\Admin\Resources\KbArticleResource;
use App\Models\KbArticle;
use App\Services\KbArticleVersionService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateKbArticle extends CreateRecord
{
    protected static string $resource = KbArticleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        if (($data['status'] ?? null) === KbArticle::STATUS_PUBLISHED) {
            $data['published_at'] = $data['published_at'] ?? now();
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        app(KbArticleVersionService::class)->snapshotIfPublished($this->getRecord(), 'create');
    }
}
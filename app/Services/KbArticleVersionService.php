<?php

namespace App\Services;

use App\Models\KbArticle;
use App\Models\KbArticleVersion;
use Illuminate\Support\Facades\Auth;

class KbArticleVersionService
{
    public function snapshotIfPublished(KbArticle $article, string $reason = 'publish', bool $notify = true): void
    {
        $article->refresh();

        if ($article->status !== KbArticle::STATUS_PUBLISHED) {
            return;
        }

        KbArticleVersion::query()->create([
            'article_id' => $article->id,
            'editor_id' => Auth::id(),
            'reason' => $reason,
            'snapshot' => $article->toVersionSnapshot(),
        ]);

        if ($notify) {
            app(KbPublishNotifier::class)->notifyManagers($article);
        }
    }
}
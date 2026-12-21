<?php

namespace App\Services;

use App\Models\KbArticle;
use App\Support\EscalationCategory;

class KbDeepLinkService
{
    public function crmEscalateUrl(?KbArticle $article = null, array $extra = []): ?string
    {
        $base = config('kb.pos_base_url');
        if ($base === '') {
            return null;
        }

        $params = array_filter([
            'source' => 'kb',
            'article_code' => $article?->code,
            'dept' => $article?->responsible_dept,
            'category' => $article ? $this->categoryFor($article) : null,
            ...$extra,
        ]);

        return $base.'/crm/escalations/create?'.http_build_query($params);
    }

    public function accountsUrl(?KbArticle $article = null): ?string
    {
        $base = config('kb.accounts_base_url');
        if ($base === '') {
            return null;
        }

        $params = array_filter([
            'source' => 'kb',
            'article_code' => $article?->code,
        ]);

        return $base.'?'.http_build_query($params);
    }

    public function categoryFor(KbArticle $article): string
    {
        $stored = $article->escalation['category'] ?? null;
        if (EscalationCategory::isValid(is_string($stored) ? $stored : null)) {
            return $stored;
        }

        $article->loadMissing('category');

        return EscalationCategory::forArticleSlug($article->category?->slug);
    }
}

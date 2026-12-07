<?php

namespace App\Services;

use App\Models\KbArticle;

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
}

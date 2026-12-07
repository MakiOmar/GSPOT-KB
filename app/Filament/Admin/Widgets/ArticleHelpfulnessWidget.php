<?php

namespace App\Filament\Admin\Widgets;

use App\Models\KbArticle;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class ArticleHelpfulnessWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.article-helpfulness';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return auth()->user()?->canViewAnalytics() ?? false;
    }

    /**
     * @return list<array{code: string, title: string, helpful: int, unhelpful: int, total: int}>
     */
    public function getRows(): array
    {
        return KbArticle::query()
            ->select([
                'kb_articles.id',
                'kb_articles.code',
                'kb_articles.title',
                DB::raw('SUM(CASE WHEN kb_article_feedback.is_helpful = 1 THEN 1 ELSE 0 END) as helpful'),
                DB::raw('SUM(CASE WHEN kb_article_feedback.is_helpful = 0 THEN 1 ELSE 0 END) as unhelpful'),
                DB::raw('COUNT(kb_article_feedback.id) as total'),
            ])
            ->join('kb_article_feedback', 'kb_article_feedback.article_id', '=', 'kb_articles.id')
            ->groupBy('kb_articles.id', 'kb_articles.code', 'kb_articles.title')
            ->orderByDesc('unhelpful')
            ->limit(15)
            ->get()
            ->map(fn ($row) => [
                'code' => (string) $row->code,
                'title' => (string) $row->title,
                'helpful' => (int) $row->helpful,
                'unhelpful' => (int) $row->unhelpful,
                'total' => (int) $row->total,
            ])
            ->all();
    }
}

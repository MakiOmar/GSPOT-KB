<?php

namespace App\Filament\Admin\Widgets;

use App\Models\KbArticle;
use App\Models\KbArticleFeedback;
use App\Models\KbSearchLog;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KbStatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'نظرة عامة';

    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->canViewAnalytics() ?? false;
    }

    protected function getStats(): array
    {
        $published = KbArticle::query()->published()->count();
        $pending = KbArticle::query()->where('status', KbArticle::STATUS_PENDING)->count();
        $zeroSearches = KbSearchLog::query()->where('hit_count', 0)->count();
        $helpful = KbArticleFeedback::query()->where('is_helpful', true)->count();
        $unhelpful = KbArticleFeedback::query()->where('is_helpful', false)->count();

        return [
            Stat::make('مقالات منشورة', (string) $published)
                ->description('متاحة للموظفين')
                ->color('success'),
            Stat::make('بانتظار الاعتماد', (string) $pending)
                ->description('تحتاج مراجعة')
                ->color('warning'),
            Stat::make('بحث بدون نتائج', (string) $zeroSearches)
                ->description('فجوات معرفة محتملة')
                ->color($zeroSearches > 0 ? 'danger' : 'gray'),
            Stat::make('تقييمات مفيدة', $helpful.' / '.($helpful + $unhelpful))
                ->description('مفيد مقابل غير مفيد')
                ->color('primary'),
        ];
    }
}

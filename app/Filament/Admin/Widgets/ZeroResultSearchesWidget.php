<?php

namespace App\Filament\Admin\Widgets;

use App\Models\KbSearchLog;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class ZeroResultSearchesWidget extends Widget
{
    protected string $view = 'filament.admin.widgets.zero-result-searches';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return auth()->user()?->canViewAnalytics() ?? false;
    }

    /**
     * @return list<array{query: string, times: int, last_at: string|null}>
     */
    public function getRows(): array
    {
        return KbSearchLog::query()
            ->select([
                'query',
                DB::raw('COUNT(*) as times'),
                DB::raw('MAX(created_at) as last_at'),
            ])
            ->where('hit_count', 0)
            ->where('query', '!=', '(featured)')
            ->groupBy('query')
            ->orderByDesc('times')
            ->limit(15)
            ->get()
            ->map(fn ($row) => [
                'query' => (string) $row->query,
                'times' => (int) $row->times,
                'last_at' => $row->last_at ? (string) $row->last_at : null,
            ])
            ->all();
    }
}

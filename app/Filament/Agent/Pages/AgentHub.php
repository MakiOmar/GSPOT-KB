<?php

namespace App\Filament\Agent\Pages;

use App\Filament\Agent\Concerns\LinksPosAccount;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\KbFavorite;
use App\Services\KbSearchService;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class AgentHub extends Page
{
    use LinksPosAccount;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'الرئيسية';

    protected static string $routePath = '/';

    protected static ?int $navigationSort = -2;

    protected string $view = 'filament.agent.pages.agent-hub';

    public string $query = '';

    public int $resultToken = 0;

    /** @var Collection<int, KbArticle> */
    public Collection $results;

    /** @var Collection<int, KbCategory> */
    public Collection $categories;

    /** @var Collection<int, KbArticle> */
    public Collection $mustRead;

    /** @var Collection<int, KbFavorite> */
    public Collection $favorites;

    public function mount(KbSearchService $search): void
    {
        $this->categories = KbCategory::query()
            ->where('is_active', true)
            ->orderBy('sort')
            ->get();

        $this->mustRead = KbArticle::query()
            ->with('category')
            ->published()
            ->where('must_read', true)
            ->orderBy('code')
            ->limit(12)
            ->get();

        $this->favorites = Favorites::queryFor(Auth::id())->limit(5)->get();

        $this->results = $search->search('', publishedOnly: true, customerSafeOnly: false);
    }

    public function search(KbSearchService $search): void
    {
        $this->results = $search->search($this->query, publishedOnly: true, customerSafeOnly: false);
        $this->resultToken++;
    }

    protected function getHeaderActions(): array
    {
        return [
            $this->linkPosAction(),
        ];
    }

    public function getTitle(): string|Htmlable
    {
        return 'مركز دعم المعرفة';
    }

    public static function getRoutePath(Panel $panel): string
    {
        return static::$routePath;
    }

    public function viewArticleUrl(string $code): string
    {
        return ViewArticle::getUrl().'?code='.urlencode($code);
    }

    public function browseCategoryUrl(string $slug): string
    {
        return BrowseCategory::getUrl().'?categorySlug='.urlencode($slug);
    }
}

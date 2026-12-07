<?php

namespace App\Filament\Agent\Pages;

use App\Models\KbArticle;
use App\Models\KbArticleFeedback;
use App\Models\KbFavorite;
use App\Models\KbRecentlyViewed;
use App\Services\KbDeepLinkService;
use App\Support\KbDecisionTreeForm;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;

class ViewArticle extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'عرض مقال';

    protected static ?string $slug = 'view-article';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.agent.pages.view-article';

    #[Url]
    public ?string $code = null;

    public ?KbArticle $article = null;

    public bool $isFavorited = false;

    public bool $hasReviewed = false;

    public ?string $treeNodeId = null;

    public ?string $treeResult = null;

    /** @var Collection<int, KbRecentlyViewed>|SupportCollection<int, KbRecentlyViewed> */
    public Collection|SupportCollection $recentlyViewed;

    public function mount(): void
    {
        $this->recentlyViewed = collect();
        $this->loadArticle();

        if ($this->article) {
            $this->recordView();
            $this->isFavorited = KbFavorite::query()
                ->where('user_id', Auth::id())
                ->where('article_id', $this->article->id)
                ->exists();
        }

        $this->recentlyViewed = KbRecentlyViewed::query()
            ->with(['article.category'])
            ->where('user_id', Auth::id())
            ->orderByDesc('viewed_at')
            ->limit(8)
            ->get();
    }

    protected function loadArticle(): void
    {
        if (blank($this->code)) {
            $this->article = null;

            return;
        }

        $this->article = KbArticle::query()
            ->with(['category', 'decisionTree'])
            ->published()
            ->where('code', $this->code)
            ->first();

        $this->hasReviewed = $this->article !== null && $this->userHasReviewed($this->article);
        $this->treeNodeId = null;
        $this->treeResult = null;
    }

    public function updatedCode(): void
    {
        $this->loadArticle();
        if ($this->article) {
            $this->recordView();
        }
    }

    protected function recordView(): void
    {
        if (! $this->article) {
            return;
        }

        KbRecentlyViewed::query()->updateOrCreate(
            [
                'user_id' => Auth::id(),
                'article_id' => $this->article->id,
            ],
            ['viewed_at' => now()],
        );
    }

    public function copyReply(): void
    {
        if (! $this->article?->approved_reply) {
            return;
        }

        $this->dispatch('copy-to-clipboard', text: $this->article->approved_reply);

        Notification::make()
            ->title('تم نسخ الرد')
            ->success()
            ->send();
    }

    public function submitFeedback(bool $helpful): void
    {
        if (! $this->article) {
            return;
        }

        // One review per agent until an admin edit clears the article's reviews.
        if ($this->userHasReviewed($this->article)) {
            $this->hasReviewed = true;

            return;
        }

        KbArticleFeedback::query()->create([
            'article_id' => $this->article->id,
            'user_id' => Auth::id(),
            'is_helpful' => $helpful,
        ]);
        $this->hasReviewed = true;

        Notification::make()
            ->title('شكراً على تقييمك')
            ->success()
            ->send();
    }

    protected function userHasReviewed(KbArticle $article): bool
    {
        return KbArticleFeedback::query()
            ->where('article_id', $article->id)
            ->where('user_id', Auth::id())
            ->exists();
    }

    public function toggleFavorite(): void
    {
        if (! $this->article) {
            return;
        }

        $favorite = KbFavorite::query()
            ->where('user_id', Auth::id())
            ->where('article_id', $this->article->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $this->isFavorited = false;
            Notification::make()->title('أُزيل من المفضلة')->success()->send();

            return;
        }

        KbFavorite::query()->create([
            'user_id' => Auth::id(),
            'article_id' => $this->article->id,
        ]);
        $this->isFavorited = true;
        Notification::make()->title('أُضيف إلى المفضلة')->success()->send();
    }

    public function chooseTreeOption(string $nextId): void
    {
        $node = $this->findTreeNode($nextId);

        if (! $node) {
            return;
        }

        if (! empty($node['result'])) {
            $this->treeResult = (string) $node['result'];
            $this->treeNodeId = null;

            return;
        }

        $this->treeNodeId = $nextId;
        $this->treeResult = null;
    }

    public function resetTree(): void
    {
        $this->treeNodeId = null;
        $this->treeResult = null;
    }

    /**
     * A null node id means the first step, whatever its id.
     *
     * @return array<string, mixed>|null
     */
    public function currentTreeNode(): ?array
    {
        if ($this->treeResult !== null) {
            return null;
        }

        if ($this->treeNodeId === null) {
            return $this->treeNodesList()[0] ?? null;
        }

        return $this->findTreeNode($this->treeNodeId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function treeNodesList(): array
    {
        return KbDecisionTreeForm::storedNodes($this->article?->decisionTree?->nodes);
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findTreeNode(string $id): ?array
    {
        foreach ($this->treeNodesList() as $node) {
            if (($node['id'] ?? null) === $id) {
                return $node;
            }
        }

        return null;
    }

    public function crmEscalateUrl(): ?string
    {
        return app(KbDeepLinkService::class)->crmEscalateUrl($this->article);
    }

    public function accountsUrl(): ?string
    {
        return app(KbDeepLinkService::class)->accountsUrl($this->article);
    }

    public function getTitle(): string|Htmlable
    {
        return $this->article?->title ?? 'عرض مقال';
    }
}
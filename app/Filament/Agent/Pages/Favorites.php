<?php

namespace App\Filament\Agent\Pages;

use App\Models\KbFavorite;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class Favorites extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?string $navigationLabel = 'المفضلة';

    protected static ?string $slug = 'favorites';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.agent.pages.favorites';

    /**
     * @return Collection<int, KbFavorite>
     */
    #[Computed]
    public function favorites(): Collection
    {
        return static::queryFor(Auth::id())->get();
    }

    /**
     * @return Builder<KbFavorite>
     */
    public static function queryFor(int|string|null $userId): Builder
    {
        return KbFavorite::query()
            ->with('article.category')
            ->where('user_id', $userId)
            ->whereHas('article', fn (Builder $query) => $query->published())
            ->latest('id');
    }

    public function removeFavorite(int $favoriteId): void
    {
        $deleted = KbFavorite::query()
            ->where('user_id', Auth::id())
            ->whereKey($favoriteId)
            ->delete();

        if ($deleted) {
            unset($this->favorites);
            Notification::make()->title('أُزيل من المفضلة')->success()->send();
        }
    }

    public function viewArticleUrl(string $code): string
    {
        return ViewArticle::getUrl().'?code='.urlencode($code);
    }

    public function getTitle(): string|Htmlable
    {
        return 'المفضلة';
    }
}

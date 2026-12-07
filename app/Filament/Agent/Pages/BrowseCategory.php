<?php

namespace App\Filament\Agent\Pages;

use App\Models\KbArticle;
use App\Models\KbCategory;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Url;

class BrowseCategory extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static ?string $navigationLabel = 'تصفح التصنيف';

    protected static ?string $slug = 'category';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.agent.pages.browse-category';

    #[Url]
    public string $categorySlug = '';

    public ?KbCategory $category = null;

    /** @var Collection<int, KbArticle> */
    public Collection $articles;

    public function mount(): void
    {
        $this->loadCategory();
    }

    public function updatedCategorySlug(): void
    {
        $this->loadCategory();
    }

    protected function loadCategory(): void
    {
        if ($this->categorySlug === '') {
            $this->category = null;
            $this->articles = collect();

            return;
        }

        $this->category = KbCategory::query()
            ->where('slug', $this->categorySlug)
            ->where('is_active', true)
            ->first();

        $this->articles = $this->category
            ? KbArticle::query()
                ->published()
                ->where('category_id', $this->category->id)
                ->orderBy('code')
                ->get()
            : collect();
    }

    public static function getRoutePath(Panel $panel): string
    {
        return '/category';
    }

    public function viewArticleUrl(string $code): string
    {
        return ViewArticle::getUrl().'?code='.urlencode($code);
    }

    public function getTitle(): string|Htmlable
    {
        return $this->category?->name ?? 'تصفح التصنيف';
    }
}
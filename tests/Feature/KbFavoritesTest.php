<?php

namespace Tests\Feature;

use App\Filament\Agent\Pages\AgentHub;
use App\Filament\Agent\Pages\Favorites;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\KbFavorite;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KbFavoritesTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;

    private User $leader;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
        $this->agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        $this->leader = User::query()->where('email', 'leader@gamesspot.local')->firstOrFail();

        Filament::setCurrentPanel(Filament::getPanel('agent'));
    }

    public function test_agent_sees_only_own_published_favorites(): void
    {
        $mine = $this->article('GS-ORD-001', 'إلغاء الأوردر');
        $draft = $this->article('GS-ORD-777', 'مسودة مفضلة', KbArticle::STATUS_DRAFT);
        $others = $this->article('GS-ORD-002', 'مفضلة زميل');

        KbFavorite::query()->create(['user_id' => $this->agent->id, 'article_id' => $mine->id]);
        KbFavorite::query()->create(['user_id' => $this->agent->id, 'article_id' => $draft->id]);
        KbFavorite::query()->create(['user_id' => $this->leader->id, 'article_id' => $others->id]);

        Livewire::actingAs($this->agent)
            ->test(Favorites::class)
            ->assertSee('GS-ORD-001')
            ->assertSee('إلغاء الأوردر')
            ->assertDontSee('GS-ORD-777')
            ->assertDontSee('GS-ORD-002');
    }

    public function test_agent_can_remove_a_favorite_but_not_another_users(): void
    {
        $article = $this->article('GS-ORD-001', 'إلغاء الأوردر');

        $mine = KbFavorite::query()->create(['user_id' => $this->agent->id, 'article_id' => $article->id]);
        $theirs = KbFavorite::query()->create(['user_id' => $this->leader->id, 'article_id' => $article->id]);

        Livewire::actingAs($this->agent)
            ->test(Favorites::class)
            ->call('removeFavorite', $theirs->id)
            ->call('removeFavorite', $mine->id)
            ->assertSee('لا توجد مقالات في مفضلتك بعد');

        $this->assertDatabaseMissing('kb_favorites', ['id' => $mine->id]);
        $this->assertDatabaseHas('kb_favorites', ['id' => $theirs->id]);
    }

    public function test_hub_lists_favorites_with_link_to_full_page(): void
    {
        $article = $this->article('GS-ORD-001', 'إلغاء الأوردر');
        KbFavorite::query()->create(['user_id' => $this->agent->id, 'article_id' => $article->id]);

        Livewire::actingAs($this->agent)
            ->test(AgentHub::class)
            ->assertSee('مفضلتي')
            ->assertSee('عرض الكل');
    }

    private function article(string $code, string $title, string $status = KbArticle::STATUS_PUBLISHED): KbArticle
    {
        $category = KbCategory::query()->firstOrCreate(
            ['slug' => 'orders'],
            ['name' => 'الأوردرات', 'sort' => 1, 'is_active' => true],
        );

        return KbArticle::query()->create([
            'code' => $code,
            'category_id' => $category->id,
            'title' => $title,
            'status' => $status,
            'published_at' => $status === KbArticle::STATUS_PUBLISHED ? now() : null,
        ]);
    }
}

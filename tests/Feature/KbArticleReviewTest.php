<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\KbArticleResource\Pages\EditKbArticle;
use App\Filament\Agent\Pages\ViewArticle;
use App\Models\KbArticle;
use App\Models\KbArticleFeedback;
use App\Models\KbCategory;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KbArticleReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;

    private User $leader;

    private KbArticle $article;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
        $this->agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        $this->leader = User::query()->where('email', 'leader@gamesspot.local')->firstOrFail();

        $category = KbCategory::query()->create(['name' => 'الأوردرات', 'slug' => 'orders', 'sort' => 1, 'is_active' => true]);
        $this->article = KbArticle::query()->create([
            'code' => 'GS-ORD-001',
            'category_id' => $category->id,
            'title' => 'إلغاء الأوردر',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function test_agent_can_review_an_article_only_once(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::actingAs($this->agent)
            ->withQueryParams(['code' => $this->article->code])
            ->test(ViewArticle::class)
            ->assertSet('hasReviewed', false)
            ->call('submitFeedback', true)
            ->assertSet('hasReviewed', true)
            ->call('submitFeedback', false);

        $this->assertSame(1, KbArticleFeedback::query()->where('user_id', $this->agent->id)->count());
    }

    public function test_reviewed_article_opens_with_review_disabled_for_that_agent_only(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('agent'));
        KbArticleFeedback::query()->create(['article_id' => $this->article->id, 'user_id' => $this->agent->id, 'is_helpful' => true]);

        Livewire::actingAs($this->agent)
            ->withQueryParams(['code' => $this->article->code])
            ->test(ViewArticle::class)
            ->assertSet('hasReviewed', true);

        Livewire::actingAs($this->leader)
            ->withQueryParams(['code' => $this->article->code])
            ->test(ViewArticle::class)
            ->assertSet('hasReviewed', false);
    }

    public function test_admin_update_resets_reviews_of_that_article_only(): void
    {
        $other = KbArticle::query()->create([
            'code' => 'GS-ORD-002',
            'category_id' => $this->article->category_id,
            'title' => 'مقال آخر',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        KbArticleFeedback::query()->create(['article_id' => $this->article->id, 'user_id' => $this->agent->id, 'is_helpful' => true]);
        KbArticleFeedback::query()->create(['article_id' => $other->id, 'user_id' => $this->agent->id, 'is_helpful' => false]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(EditKbArticle::class, ['record' => $this->article->getRouteKey()])
            ->fillForm([
                'title' => 'إلغاء الأوردر (محدّث)',
                'escalation' => ['category' => 'physical_products'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(0, $this->article->feedback()->count());
        $this->assertSame(1, $other->feedback()->count());

        Filament::setCurrentPanel(Filament::getPanel('agent'));
        Livewire::actingAs($this->agent)
            ->withQueryParams(['code' => $this->article->code])
            ->test(ViewArticle::class)
            ->assertSet('hasReviewed', false);
    }
}

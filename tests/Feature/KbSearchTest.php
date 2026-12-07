<?php

namespace Tests\Feature;

use App\Filament\Agent\Pages\AgentHub;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\User;
use App\Services\KbSearchService;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KbSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_cannot_see_unpublished_via_search_service(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $category = KbCategory::query()->create([
            'slug' => 'digital-games-accounts',
            'name' => 'رقمي',
            'sort' => 1,
            'is_active' => true,
        ]);

        KbArticle::query()->create([
            'code' => 'GS-DIG-004',
            'category_id' => $category->id,
            'title' => 'ظهور علامة القفل على اللعبة',
            'title_en_search' => 'Game Locked',
            'description' => 'اللعبة مقفولة',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
            'customer_safe' => true,
        ]);

        KbArticle::query()->create([
            'code' => 'GS-DIG-999',
            'category_id' => $category->id,
            'title' => 'مسودة قفل',
            'description' => 'اللعبة مقفولة draft',
            'status' => KbArticle::STATUS_DRAFT,
            'customer_safe' => true,
        ]);

        $results = app(KbSearchService::class)->search('قفل', publishedOnly: true);

        $this->assertTrue($results->contains(fn ($a) => $a->code === 'GS-DIG-004'));
        $this->assertFalse($results->contains(fn ($a) => $a->code === 'GS-DIG-999'));
    }

    public function test_agent_hub_search_renders_the_result_list(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $category = KbCategory::query()->create([
            'slug' => 'digital-games-accounts',
            'name' => 'رقمي',
            'sort' => 1,
            'is_active' => true,
        ]);

        KbArticle::query()->create([
            'code' => 'GS-DIG-004',
            'category_id' => $category->id,
            'title' => 'ظهور علامة القفل على اللعبة',
            'description' => 'اللعبة مقفولة',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
            'customer_safe' => true,
        ]);

        $agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();

        Filament::setCurrentPanel(Filament::getPanel('agent'));

        Livewire::actingAs($agent)
            ->test(AgentHub::class)
            ->set('query', 'اللعبة مقفولة')
            ->call('search')
            ->assertSet('resultToken', 1)
            ->assertSee('نتائج البحث')
            ->assertSee('GS-DIG-004')
            ->assertSee('wire:key="agent-hub-results-1"', false)
            ->assertDontSee('مقالات مميزة');
    }

    public function test_machine_api_requires_token_and_strips_to_customer_safe(): void
    {
        config(['kb.machine_api_token' => 'test-token']);

        $category = KbCategory::query()->create([
            'slug' => 'digital-games-accounts',
            'name' => 'رقمي',
            'sort' => 1,
            'is_active' => true,
        ]);

        KbArticle::query()->create([
            'code' => 'GS-DIG-001',
            'category_id' => $category->id,
            'title' => 'Primary vs Secondary',
            'description' => 'فرق Primary و Secondary',
            'approved_reply' => 'الرد المعتمد',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
            'customer_safe' => true,
            'escalation' => ['when' => 'internal only'],
        ]);

        $this->getJson('/api/v1/articles/GS-DIG-001')
            ->assertUnauthorized();

        $this->withToken('test-token')
            ->getJson('/api/v1/articles/GS-DIG-001')
            ->assertOk()
            ->assertJsonPath('data.code', 'GS-DIG-001')
            ->assertJsonMissingPath('data.escalation');
    }

    public function test_agent_user_has_agent_role(): void
    {
        $this->seed(RolesAndUsersSeeder::class);

        $user = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        $this->assertTrue($user->hasRole('agent'));
        $this->assertTrue(Role::query()->where('name', 'agent')->exists());
    }
}

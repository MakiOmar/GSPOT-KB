<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\KbArticleResource\Pages\CreateKbArticle;
use App\Filament\Admin\Resources\KbArticleResource\Pages\EditKbArticle;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\User;
use App\Services\KbArticleCodeGenerator;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KbArticleCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_next_code_continues_the_category_series_and_skips_other_prefixes(): void
    {
        $digital = KbCategory::query()->create([
            'name' => 'الألعاب الرقمية',
            'slug' => 'digital-games-accounts',
            'sort' => 1,
            'is_active' => true,
        ]);
        $orders = KbCategory::query()->create([
            'name' => 'الأوردرات',
            'slug' => 'orders-online',
            'sort' => 2,
            'is_active' => true,
        ]);

        KbArticle::query()->create([
            'code' => 'GS-DIG-018',
            'category_id' => $digital->id,
            'title' => 'مقال رقمي',
            'status' => KbArticle::STATUS_DRAFT,
        ]);
        KbArticle::query()->create([
            'code' => 'GS-CS-005',
            'category_id' => $digital->id,
            'title' => 'كود قديم',
            'status' => KbArticle::STATUS_DRAFT,
        ]);

        $generator = app(KbArticleCodeGenerator::class);

        $this->assertSame('GS-DIG-019', $generator->nextForCategoryId($digital->id));
        $this->assertSame('GS-ORD-001', $generator->nextForCategoryId($orders->id));
    }

    public function test_unknown_category_gets_a_prefix_from_its_slug(): void
    {
        $category = KbCategory::query()->create([
            'name' => 'موضوع جديد',
            'slug' => 'new-topic',
            'sort' => 1,
            'is_active' => true,
        ]);

        $this->assertSame('NEW', app(KbArticleCodeGenerator::class)->prefixFor($category));
        $this->assertSame('GS-NEW-001', app(KbArticleCodeGenerator::class)->nextForCategoryId($category->id));
    }

    public function test_creating_an_article_assigns_a_unique_code_and_ignores_a_typed_one(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        $orders = KbCategory::query()->create([
            'name' => 'الأوردرات',
            'slug' => 'orders-online',
            'sort' => 1,
            'is_active' => true,
        ]);
        $shipping = KbCategory::query()->create([
            'name' => 'الشحن',
            'slug' => 'shipping-delivery',
            'sort' => 2,
            'is_active' => true,
        ]);

        Livewire::actingAs($admin)
            ->test(CreateKbArticle::class)
            ->fillForm(['category_id' => $orders->id])
            ->assertFormSet(['code' => 'GS-ORD-001'])
            ->fillForm([
                'code' => 'GS-HACK-999',
                'title' => 'إلغاء الأوردر',
                'status' => KbArticle::STATUS_DRAFT,
                'escalation' => ['category' => 'physical_products'],
                'steps' => [
                    ['title' => 'الخطوة', 'body' => 'اطلب رقم الأوردر.'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::actingAs($admin)
            ->test(CreateKbArticle::class)
            ->fillForm([
                'category_id' => $orders->id,
                'title' => 'تعديل الأوردر',
                'status' => KbArticle::STATUS_DRAFT,
                'escalation' => ['category' => 'physical_products'],
                'steps' => [
                    ['title' => 'الخطوة', 'body' => 'راجع الحالة.'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::actingAs($admin)
            ->test(CreateKbArticle::class)
            ->fillForm([
                'category_id' => $shipping->id,
                'title' => 'تأخير الشحن',
                'status' => KbArticle::STATUS_DRAFT,
                'escalation' => ['category' => 'physical_products'],
                'steps' => [
                    ['title' => 'الخطوة', 'body' => 'تابع مع شركة الشحن.'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('kb_articles', ['title' => 'إلغاء الأوردر', 'code' => 'GS-ORD-001']);
        $this->assertDatabaseHas('kb_articles', ['title' => 'تعديل الأوردر', 'code' => 'GS-ORD-002']);
        $this->assertDatabaseHas('kb_articles', ['title' => 'تأخير الشحن', 'code' => 'GS-SHP-001']);
        $this->assertDatabaseMissing('kb_articles', ['code' => 'GS-HACK-999']);
    }

    public function test_editing_an_article_does_not_change_its_code(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $admin = User::query()->where('email', 'admin@gamesspot.local')->firstOrFail();

        $orders = KbCategory::query()->create([
            'name' => 'الأوردرات',
            'slug' => 'orders-online',
            'sort' => 1,
            'is_active' => true,
        ]);
        $article = KbArticle::query()->create([
            'code' => 'GS-ORD-001',
            'category_id' => $orders->id,
            'title' => 'إلغاء الأوردر',
            'status' => KbArticle::STATUS_DRAFT,
        ]);

        Livewire::actingAs($admin)
            ->test(EditKbArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm([
                'code' => 'GS-ORD-999',
                'title' => 'إلغاء الأوردر (محدّث)',
                'category_id' => $orders->id,
                'escalation' => ['category' => 'physical_products'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $article->refresh();
        $this->assertSame('GS-ORD-001', $article->code);
        $this->assertSame('إلغاء الأوردر (محدّث)', $article->title);
    }
}

<?php

namespace Tests\Feature;

use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Services\KbDeepLinkService;
use App\Support\EscalationCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KbDeepLinkServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_crm_link_includes_article_fields_and_category(): void
    {
        config(['kb.pos_base_url' => 'https://pos.example.test']);

        $category = KbCategory::query()->create([
            'slug' => 'digital-games-accounts',
            'name' => 'رقمي',
            'sort' => 1,
            'is_active' => true,
        ]);

        $article = KbArticle::query()->create([
            'code' => 'GS-DIG-004',
            'category_id' => $category->id,
            'title' => 'قفل',
            'status' => KbArticle::STATUS_PUBLISHED,
            'responsible_dept' => 'Accounts',
            'escalation' => [
                'when' => 'عند الحاجة',
                'category' => EscalationCategory::DIGITAL_ACCOUNTS,
                'department' => 'Accounts',
            ],
        ]);

        $url = app(KbDeepLinkService::class)->crmEscalateUrl($article);

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://pos.example.test/crm/escalations/create?', $url);
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame('kb', $query['source']);
        $this->assertSame('GS-DIG-004', $query['article_code']);
        $this->assertSame('Accounts', $query['dept']);
        $this->assertSame('digital_accounts', $query['category']);
    }

    public function test_missing_or_unknown_category_falls_back_from_article_slug_then_general(): void
    {
        config(['kb.pos_base_url' => 'https://pos.example.test']);

        $orders = KbCategory::query()->create([
            'slug' => 'orders-online',
            'name' => 'أوردرات',
            'sort' => 1,
            'is_active' => true,
        ]);
        $finance = KbCategory::query()->create([
            'slug' => 'finance-payments',
            'name' => 'مالية',
            'sort' => 2,
            'is_active' => true,
        ]);

        $physical = KbArticle::query()->create([
            'code' => 'GS-ORD-001',
            'category_id' => $orders->id,
            'title' => 'إلغاء',
            'status' => KbArticle::STATUS_PUBLISHED,
            'responsible_dept' => 'Call Center',
            'escalation' => ['when' => 'x', 'category' => 'not-a-category'],
        ]);
        $general = KbArticle::query()->create([
            'code' => 'GS-FIN-001',
            'category_id' => $finance->id,
            'title' => 'تحويل',
            'status' => KbArticle::STATUS_PUBLISHED,
            'escalation' => ['when' => 'x'],
        ]);

        $service = app(KbDeepLinkService::class);

        parse_str((string) parse_url((string) $service->crmEscalateUrl($physical), PHP_URL_QUERY), $physicalQuery);
        parse_str((string) parse_url((string) $service->crmEscalateUrl($general), PHP_URL_QUERY), $generalQuery);

        $this->assertSame('physical_products', $physicalQuery['category']);
        $this->assertSame('general', $generalQuery['category']);
        $this->assertArrayNotHasKey('dept', $generalQuery);
    }
}

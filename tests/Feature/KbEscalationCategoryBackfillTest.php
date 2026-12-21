<?php

namespace Tests\Feature;

use App\Models\KbArticle;
use App\Models\KbCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KbEscalationCategoryBackfillTest extends TestCase
{
    use RefreshDatabase;

    public function test_backfill_sets_missing_category_and_keeps_other_escalation_fields(): void
    {
        $category = KbCategory::query()->create([
            'slug' => 'shipping-delivery',
            'name' => 'شحن',
            'sort' => 1,
            'is_active' => true,
        ]);

        $article = KbArticle::query()->create([
            'code' => 'GS-SHP-001',
            'category_id' => $category->id,
            'title' => 'شحن',
            'status' => KbArticle::STATUS_DRAFT,
            'escalation' => [
                'when' => 'إذا لم تحل',
                'department' => 'Team Leader',
                'instructions' => 'صعّد',
            ],
        ]);

        $this->artisan('kb:backfill-escalation-category')->assertSuccessful();

        $article->refresh();
        $this->assertSame('physical_products', $article->escalation['category']);
        $this->assertSame('إذا لم تحل', $article->escalation['when']);
        $this->assertSame('Team Leader', $article->escalation['department']);
        $this->assertSame('صعّد', $article->escalation['instructions']);
    }
}

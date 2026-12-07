<?php

namespace Tests\Feature;

use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Services\KbAiAssistantService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class KbAiAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'kb.ai.enabled' => true,
            'kb.ai.api_key' => 'test-openai-key',
            'kb.ai.base_url' => 'https://api.openai.com/v1',
            'kb.ai.model' => 'gpt-4o-mini',
            'kb.machine_api_token' => 'test-token',
        ]);
    }

    public function test_ask_grounds_answer_with_citations_from_kb(): void
    {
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
            'description' => 'العميل يشوف قفل على اللعبة',
            'approved_reply' => 'ابعتلنا صورة الرسالة',
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
            'customer_safe' => true,
            'responsible_dept' => 'Accounts',
            'steps' => [['title' => 'تحقق', 'body' => 'حدد Primary أو Secondary']],
        ]);

        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => "اتأكد من نوع الأكونت Primary/Secondary ثم صعّد لو استمرت.\n[GS-DIG-004]",
                    ],
                ]],
            ], 200),
        ]);

        $result = app(KbAiAssistantService::class)->ask('اللعبة مقفولة', 'staff');

        $this->assertStringContainsString('GS-DIG-004', $result['answer']);
        $this->assertSame('GS-DIG-004', $result['citations'][0]['code'] ?? null);
        $this->assertNotNull($result['conversation_id']);

        Http::assertSent(function ($request) {
            $body = $request->data();
            $blob = json_encode($body, JSON_UNESCAPED_UNICODE);

            return $request->url() === 'https://api.openai.com/v1/chat/completions'
                && str_contains((string) $blob, 'GS-DIG-004')
                && str_contains((string) $blob, 'اللعبة مقفولة');
        });
    }

    public function test_machine_ask_api_requires_token_and_returns_data(): void
    {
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
            'status' => KbArticle::STATUS_PUBLISHED,
            'published_at' => now(),
            'customer_safe' => true,
        ]);

        Http::fake([
            'api.openai.com/v1/chat/completions' => Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => 'Primary يشتغل بدون نت من أي يوزر. [GS-DIG-001]',
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/api/v1/ask', ['question' => 'ايه الفرق بين primary و secondary'])
            ->assertUnauthorized();

        $this->withToken('test-token')
            ->postJson('/api/v1/ask', [
                'question' => 'ايه الفرق بين primary و secondary',
                'audience' => 'customer',
            ])
            ->assertOk()
            ->assertJsonPath('data.citations.0.code', 'GS-DIG-001');
    }

    public function test_ask_returns_503_when_ai_disabled(): void
    {
        config(['kb.ai.api_key' => '']);

        $this->withToken('test-token')
            ->postJson('/api/v1/ask', ['question' => 'hello'])
            ->assertStatus(503);
    }
}

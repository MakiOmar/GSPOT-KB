<?php

namespace Tests\Feature;

use App\Filament\Agent\Pages\ViewArticle;
use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\User;
use App\Support\EscalationCategory;
use Database\Seeders\RolesAndUsersSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class KbPosEscalationTest extends TestCase
{
    use RefreshDatabase;

    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
        $this->agent = User::query()->where('email', 'agent@gamesspot.local')->firstOrFail();
        Filament::setCurrentPanel(Filament::getPanel('agent'));

        config([
            'kb.pos_api_base' => 'http://pos.test',
            'kb.pos_api_caller_secret' => 'kb-secret',
            'kb.pos_base_url' => 'https://pos.example.test',
        ]);
    }

    public function test_escalate_without_token_shows_link_form_and_does_not_submit(): void
    {
        Http::fake([
            'http://pos.test/*' => Http::response(['message' => 'Invalid credentials'], 401),
        ]);
        $article = $this->article(EscalationCategory::GENERAL);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code])
            ->assertSee('تصعيد CRM')
            ->callAction('escalateCrm', [
                'username' => 'pos-agent',
                'password' => 'secret-pass',
                'totp_code' => '123456',
            ]);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/api/kb/v1/auth/token'));
        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/api/kb/v1/escalations'));
        $this->assertNull($this->agent->fresh()->pos_token);
    }

    public function test_expired_token_is_cleared_on_article_mount(): void
    {
        $this->agent->forceFill([
            'pos_user_id' => 9,
            'pos_username' => 'pos-agent',
            'pos_token' => 'expired-token',
            'pos_token_expires_at' => now()->subMinute(),
        ])->save();

        $article = $this->article(EscalationCategory::GENERAL);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code]);

        $this->agent->refresh();
        $this->assertNull($this->agent->pos_token);
        $this->assertNull($this->agent->pos_token_expires_at);
    }

    public function test_successful_link_stores_encrypted_token_and_expiry(): void
    {
        Http::fake([
            'http://pos.test/api/kb/v1/auth/token' => Http::response([
                'token' => 'plain-pos-token',
                'token_type' => 'Bearer',
                'expires_at' => now()->addDays(7)->toIso8601String(),
                'user_id' => 44,
                'username' => 'pos-agent',
            ], 200),
        ]);

        $article = $this->article(EscalationCategory::GENERAL);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code])
            ->callAction('linkPos', [
                'username' => 'pos-agent',
                'password' => 'secret-pass',
                'totp_code' => '123456',
            ]);

        $this->agent->refresh();
        $this->assertSame(44, (int) $this->agent->pos_user_id);
        $this->assertSame('pos-agent', $this->agent->pos_username);
        $this->assertSame('plain-pos-token', $this->agent->pos_token);
        $this->assertTrue($this->agent->pos_token_expires_at->isFuture());

        $stored = (string) DB::table('users')->where('id', $this->agent->id)->value('pos_token');
        $this->assertNotSame('plain-pos-token', $stored);
        $this->assertNotSame('', $stored);
    }

    public function test_accounts_modal_requires_checklist_fields(): void
    {
        $this->linkAgent();
        Http::fake([
            'http://pos.test/*' => Http::response([
                'user_id' => 44,
                'username' => 'pos-agent',
                'locations' => [['id' => 1, 'name' => 'Main']],
                'data' => [],
            ], 200),
        ]);

        $article = $this->article(EscalationCategory::DIGITAL_ACCOUNTS);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code])
            ->callAction('escalateCrm', [
                'contact_id' => 10,
                'phone' => '01000000000',
                'location_id' => 1,
            ])
            ->assertHasActionErrors([
                'customer_name',
                'product',
                'device',
                'account_type',
                'problem',
                'troubleshooting',
                'warranty',
            ]);
    }

    public function test_successful_submit_sends_category_article_code_and_packed_description(): void
    {
        $this->linkAgent();
        Http::fake(function ($request) {
            if (str_contains($request->url(), '/api/kb/v1/escalations')) {
                return Http::response([
                    'id' => 88,
                    'reference_no' => 'ESC-0088',
                    'url' => 'http://pos.test/crm/escalations/88',
                ], 201);
            }

            return Http::response([
                'user_id' => 44,
                'username' => 'pos-agent',
                'locations' => [['id' => 3, 'name' => 'Main']],
                'data' => [['id' => 10, 'name' => 'عميل', 'mobile' => '01000000000', 'label' => 'عميل', 'type' => 'customer']],
            ], 200);
        });

        $article = $this->article(EscalationCategory::GENERAL);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code])
            ->callAction('escalateCrm', [
                'contact_id' => 10,
                'phone' => '01000000000',
                'location_id' => 3,
                'problem' => 'العميل لم يستلم الرد',
            ])
            ->assertHasNoActionErrors();

        Http::assertSent(function ($request) use ($article) {
            if (! str_contains($request->url(), '/api/kb/v1/escalations')) {
                return false;
            }

            $data = $request->data();

            return $request->hasHeader('X-KB-Caller', 'kb-secret')
                && $request->hasHeader('Authorization', 'Bearer linked-token')
                && ($data['category'] ?? null) === EscalationCategory::GENERAL
                && ($data['kb_article_code'] ?? null) === $article->code
                && str_contains((string) ($data['description'] ?? ''), 'العميل لم يستلم الرد');
        });
    }

    public function test_phone_search_requests_mobile_and_loads_the_selected_contact(): void
    {
        $this->linkAgent();
        Http::fake(function ($request) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            if (str_contains($request->url(), '/api/kb/v1/contacts') && isset($query['phone'])) {
                return Http::response([
                    'data' => [[
                        'id' => 10,
                        'name' => 'عميل',
                        'mobile' => '01026795795',
                        'label' => '01026795795 - عميل',
                        'type' => 'customer',
                    ]],
                ], 200);
            }

            if (str_contains($request->url(), '/api/kb/v1/contacts') && isset($query['id'])) {
                return Http::response([
                    'data' => [[
                        'id' => 10,
                        'name' => 'عميل',
                        'mobile' => '01026795795',
                        'label' => '01026795795 - عميل',
                        'type' => 'customer',
                    ]],
                ], 200);
            }

            return Http::response([
                'user_id' => 44,
                'username' => 'pos-agent',
                'locations' => [['id' => 1, 'name' => 'Main']],
                'data' => [],
            ], 200);
        });

        $client = app(\App\Services\PosEscalationClient::class);

        $rows = $client->searchContactsByPhone($this->agent->fresh(), '01026795795', EscalationCategory::GENERAL);
        $this->assertSame(10, $rows[0]['id']);
        $this->assertSame('01026795795', $rows[0]['mobile']);

        $contact = $client->findContact($this->agent->fresh(), 10, EscalationCategory::GENERAL);
        $this->assertSame('عميل', $contact['name'] ?? null);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/api/kb/v1/contacts')
                && str_contains($request->url(), 'phone=01026795795')
                && ! str_contains($request->url(), 'id=01026795795');
        });
        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/api/kb/v1/contacts')
                && str_contains($request->url(), 'id=10');
        });
    }

    public function test_escalate_button_hidden_when_api_unset(): void
    {
        config([
            'kb.pos_api_base' => '',
            'kb.pos_api_caller_secret' => '',
        ]);
        $article = $this->article(EscalationCategory::GENERAL);

        Livewire::actingAs($this->agent)
            ->test(ViewArticle::class, ['code' => $article->code])
            ->assertDontSee('تصعيد CRM');
    }

    private function linkAgent(): void
    {
        $this->agent->forceFill([
            'pos_user_id' => 44,
            'pos_username' => 'pos-agent',
            'pos_token' => 'linked-token',
            'pos_token_expires_at' => now()->addDay(),
        ])->save();
        $this->agent->refresh();
    }

    private function article(string $category): KbArticle
    {
        $kbCategory = KbCategory::query()->create([
            'slug' => 'cat-'.uniqid(),
            'name' => 'تصنيف',
            'sort' => 1,
            'is_active' => true,
        ]);

        return KbArticle::query()->create([
            'code' => 'GS-TST-'.uniqid(),
            'category_id' => $kbCategory->id,
            'title' => 'مقال اختبار',
            'status' => KbArticle::STATUS_PUBLISHED,
            'responsible_dept' => $category === EscalationCategory::DIGITAL_ACCOUNTS ? 'Accounts' : 'Call Center',
            'escalation' => [
                'when' => 'عند الحاجة',
                'category' => $category,
                'department' => 'Call Center',
            ],
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\KbAiConversation;
use App\Models\KbAiMessage;
use App\Models\KbArticle;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class KbAiAssistantService
{
    public function __construct(
        private KbSearchService $search,
    ) {}

    public function isEnabled(): bool
    {
        return (bool) config('kb.ai.enabled')
            && filled(config('kb.ai.api_key'));
    }

    /**
     * @param  list<array{role: string, content: string}>  $history
     * @return array{
     *   answer: string,
     *   citations: list<array{code: string, title: string}>,
     *   conversation_id: int|null,
     *   retrieved_codes: list<string>,
     *   refused: bool
     * }
     */
    public function ask(
        string $question,
        string $audience = 'staff',
        ?int $conversationId = null,
        array $history = [],
    ): array {
        if (! $this->isEnabled()) {
            throw new RuntimeException('مساعد المعرفة غير مفعّل. أضف OPENAI_API_KEY في .env');
        }

        $audience = in_array($audience, ['staff', 'customer'], true) ? $audience : 'staff';
        $question = trim($question);
        if ($question === '') {
            throw new RuntimeException('السؤال فارغ.');
        }

        $articles = $this->retrieve($question, $audience);
        $citations = $articles->map(fn (KbArticle $a) => [
            'code' => $a->code,
            'title' => $a->title,
        ])->values()->all();

        $messages = [
            ['role' => 'system', 'content' => $this->systemPrompt($audience)],
            ['role' => 'system', 'content' => $this->contextBlock($articles, $audience)],
        ];

        foreach (array_slice($history, -8) as $turn) {
            if (! isset($turn['role'], $turn['content'])) {
                continue;
            }
            if (! in_array($turn['role'], ['user', 'assistant'], true)) {
                continue;
            }
            $messages[] = [
                'role' => $turn['role'],
                'content' => (string) $turn['content'],
            ];
        }

        $messages[] = ['role' => 'user', 'content' => $question];

        $raw = $this->chatCompletions($messages);
        $answer = trim((string) data_get($raw, 'choices.0.message.content', ''));
        if ($answer === '') {
            throw new RuntimeException('لم يُرجع OpenAI رداً.');
        }

        $refused = $articles->isEmpty()
            || str_contains($answer, 'لا توجد معلومة معتمدة')
            || str_contains(mb_strtolower($answer), 'i don\'t have');

        $conversation = $this->persistTurn(
            conversationId: $conversationId,
            question: $question,
            answer: $answer,
            audience: $audience,
            citations: $citations,
            retrievedCodes: $articles->pluck('code')->all(),
        );

        return [
            'answer' => $answer,
            'citations' => $citations,
            'conversation_id' => $conversation?->id,
            'retrieved_codes' => $articles->pluck('code')->values()->all(),
            'refused' => $refused,
        ];
    }

    /**
     * @return Collection<int, KbArticle>
     */
    public function retrieve(string $question, string $audience): Collection
    {
        $limit = max(1, (int) config('kb.ai.retrieve_limit', 6));
        $customerSafeOnly = $audience === 'customer';

        return $this->search
            ->search($question, publishedOnly: true, customerSafeOnly: $customerSafeOnly)
            ->take($limit)
            ->values();
    }

    protected function systemPrompt(string $audience): string
    {
        if ($audience === 'customer') {
            return implode("\n", [
                'أنت مساعد Games Spot للعملاء في مصر.',
                'جاوب بالعامية المصرية المهذبة والقصيرة.',
                'اعتمد فقط على مقاطع المعرفة المعتمدة الممررة لك.',
                'إذا لم تكفِ المعرفة، قل بوضوح أنه لا توجد معلومة معتمدة واطلب التواصل مع الدعم.',
                'لا تكشف إجراءات داخلية أو كلمات سر أو 2FA أو سياسات موظفين.',
                'عند الاستشهاد اذكر كود المقال مثل GS-DIG-004.',
            ]);
        }

        return implode("\n", [
            'أنت مساعد داخلي لموظفي الكول سنتر في Games Spot.',
            'الواجهة عربية؛ يمكن ذكر مصطلحات إنجليزية داخلية (Primary/Secondary) عند الحاجة.',
            'اعتمد فقط على مقالات قاعدة المعرفة الممررة لك (سياسات الشركة المعتمدة).',
            'أعطِ خطوات عملية مرتبة، ومتى يصعّد الموظف، والرد المعتمد إن وُجد.',
            'إذا لم تكفِ المقالات، قل: لا توجد معلومة معتمدة في قاعدة المعرفة — صعّد لـ Team Leader.',
            'لا تخترع أسعار أو مدد ضمان أو سياسات غير موجودة في السياق.',
            'اختم بأكواد المقالات المستخدمة بين أقواس مثل [GS-DIG-004].',
        ]);
    }

    /**
     * @param  Collection<int, KbArticle>  $articles
     */
    protected function contextBlock(Collection $articles, string $audience): string
    {
        if ($articles->isEmpty()) {
            return 'لا توجد مقالات مسترجعة لهذا السؤال. أخبر المستخدم أنه لا توجد معلومة معتمدة.';
        }

        $chunks = [];
        foreach ($articles as $article) {
            $parts = [
                'CODE: '.$article->code,
                'TITLE: '.$article->title,
                'CATEGORY: '.($article->category?->name ?? ''),
            ];

            if ($audience === 'staff') {
                $parts[] = 'DESCRIPTION: '.Str::limit((string) $article->description, 1200);
                $parts[] = 'STEPS: '.Str::limit(json_encode($article->steps, JSON_UNESCAPED_UNICODE) ?: '', 1500);
                $parts[] = 'ESCALATION: '.Str::limit(json_encode($article->escalation, JSON_UNESCAPED_UNICODE) ?: '', 500);
                $parts[] = 'APPROVED_REPLY: '.Str::limit((string) $article->approved_reply, 800);
                $parts[] = 'DEPT: '.(string) $article->responsible_dept;
            } else {
                $parts[] = 'SAFE_DESCRIPTION: '.Str::limit((string) $article->description, 800);
                $parts[] = 'APPROVED_REPLY: '.Str::limit((string) $article->approved_reply, 800);
            }

            $chunks[] = implode("\n", $parts);
        }

        return "مقالات المعرفة المعتمدة:\n\n".implode("\n\n---\n\n", $chunks);
    }

    /**
     * @param  list<array{role: string, content: string}>  $messages
     * @return array<string, mixed>
     */
    protected function chatCompletions(array $messages): array
    {
        $base = (string) config('kb.ai.base_url');
        $key = (string) config('kb.ai.api_key');

        try {
            $response = Http::withToken($key)
                ->acceptJson()
                ->timeout((int) config('kb.ai.timeout', 45))
                ->post($base.'/chat/completions', [
                    'model' => (string) config('kb.ai.model'),
                    'temperature' => (float) config('kb.ai.temperature', 0.2),
                    'max_tokens' => (int) config('kb.ai.max_tokens', 900),
                    'messages' => $messages,
                ])
                ->throw()
                ->json();
        } catch (RequestException $e) {
            Log::warning('KB OpenAI request failed', [
                'status' => $e->response?->status(),
                'body' => $e->response?->json(),
            ]);

            throw new RuntimeException('فشل الاتصال بـ OpenAI. تحقق من المفتاح والشبكة.');
        } catch (ConnectionException $e) {
            Log::warning('KB OpenAI connection failed', ['message' => $e->getMessage()]);

            throw new RuntimeException('فشل الاتصال بـ OpenAI. تحقق من المفتاح والشبكة.');
        }

        return is_array($response) ? $response : [];
    }

    /**
     * @param  list<array{code: string, title: string}>  $citations
     * @param  list<string>  $retrievedCodes
     */
    protected function persistTurn(
        ?int $conversationId,
        string $question,
        string $answer,
        string $audience,
        array $citations,
        array $retrievedCodes,
    ): ?KbAiConversation {
        if (! class_exists(KbAiConversation::class)) {
            return null;
        }

        $conversation = $conversationId
            ? KbAiConversation::query()->find($conversationId)
            : null;

        if (! $conversation) {
            $conversation = KbAiConversation::query()->create([
                'user_id' => Auth::id(),
                'audience' => $audience,
                'title' => Str::limit($question, 80),
            ]);
        }

        KbAiMessage::query()->create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $question,
        ]);

        KbAiMessage::query()->create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $answer,
            'citations' => $citations,
            'retrieved_codes' => $retrievedCodes,
        ]);

        $conversation->touch();

        return $conversation;
    }
}

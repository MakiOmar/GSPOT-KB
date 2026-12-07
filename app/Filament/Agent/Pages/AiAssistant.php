<?php

namespace App\Filament\Agent\Pages;

use App\Services\KbAiAssistantService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use RuntimeException;
use Throwable;

class AiAssistant extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'المساعد الذكي';

    protected static ?string $slug = 'ai-assistant';

    protected static ?int $navigationSort = -1;

    protected string $view = 'filament.agent.pages.ai-assistant';

    public string $question = '';

    public ?int $conversationId = null;

    /** @var list<array{role: string, content: string, citations?: list<array{code: string, title: string}>}> */
    public array $messages = [];

    public bool $busy = false;

    public function getTitle(): string|Htmlable
    {
        return 'المساعد الذكي — قاعدة المعرفة';
    }

    public function ask(KbAiAssistantService $assistant): void
    {
        $question = trim($this->question);
        if ($question === '') {
            return;
        }

        if (! $assistant->isEnabled()) {
            Notification::make()
                ->title('OpenAI غير مفعّل')
                ->body('أضف OPENAI_API_KEY في ملف .env ثم حدّث الصفحة.')
                ->danger()
                ->send();

            return;
        }

        $this->busy = true;
        $history = array_map(
            fn (array $m) => ['role' => $m['role'], 'content' => $m['content']],
            $this->messages
        );

        try {
            $result = $assistant->ask(
                question: $question,
                audience: 'staff',
                conversationId: $this->conversationId,
                history: $history,
            );

            $this->messages[] = ['role' => 'user', 'content' => $question];
            $this->messages[] = [
                'role' => 'assistant',
                'content' => $result['answer'],
                'citations' => $result['citations'],
            ];
            $this->conversationId = $result['conversation_id'];
            $this->question = '';
        } catch (RuntimeException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        } catch (Throwable $e) {
            report($e);
            Notification::make()->title('حدث خطأ أثناء طلب المساعد')->danger()->send();
        } finally {
            $this->busy = false;
        }
    }

    public function resetChat(): void
    {
        $this->messages = [];
        $this->conversationId = null;
        $this->question = '';
    }

    public function viewArticleUrl(string $code): string
    {
        return ViewArticle::getUrl().'?code='.urlencode($code);
    }
}

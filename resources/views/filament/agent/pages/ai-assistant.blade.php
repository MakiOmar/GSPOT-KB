<x-filament-panels::page>
    <div class="mx-auto flex max-w-3xl flex-col gap-4">
        <div class="rounded-xl border border-primary-200 bg-primary-50/40 p-4 text-sm dark:border-primary-500/30 dark:bg-primary-500/10">
            المساعد يعتمد على مقالات قاعدة المعرفة المنشورة فقط (OpenAI). إن لم يجد معلومة معتمدة سيطلب التصعيد بدل الاختراع.
        </div>

        <div class="min-h-[320px] space-y-3 rounded-xl bg-white p-4 ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            @forelse ($messages as $message)
                <div @class([
                    'rounded-lg p-3 text-sm whitespace-pre-wrap',
                    'bg-gray-50 dark:bg-white/5' => $message['role'] === 'user',
                    'bg-emerald-50 dark:bg-emerald-500/10' => $message['role'] === 'assistant',
                ])>
                    <div class="mb-1 text-xs font-semibold text-gray-500">
                        {{ $message['role'] === 'user' ? 'أنت' : 'المساعد' }}
                    </div>
                    <div>{{ $message['content'] }}</div>
                    @if (! empty($message['citations']))
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($message['citations'] as $citation)
                                <a
                                    href="{{ $this->viewArticleUrl($citation['code']) }}"
                                    class="rounded bg-white px-2 py-1 text-xs font-mono text-primary-700 ring-1 ring-primary-200 dark:bg-gray-950 dark:text-primary-300 dark:ring-primary-500/30"
                                >
                                    {{ $citation['code'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="py-16 text-center text-sm text-gray-500">
                    اسأل عن مشكلة عميل، مثال: اللعبة عليها قفل Primary
                </p>
            @endforelse
        </div>

        <form wire:submit="ask" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label class="text-sm font-medium">سؤالك</label>
                <textarea
                    wire:model="question"
                    rows="3"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                    placeholder="اكتب سؤال الموظف أو وصف مشكلة العميل..."
                    @disabled($busy)
                ></textarea>
            </div>
            <div class="flex gap-2">
                <x-filament::button type="submit" icon="heroicon-o-sparkles" wire:loading.attr="disabled">
                    إرسال
                </x-filament::button>
                <x-filament::button type="button" color="gray" wire:click="resetChat">
                    محادثة جديدة
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>

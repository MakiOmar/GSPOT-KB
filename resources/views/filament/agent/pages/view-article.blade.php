<x-filament-panels::page>
    <div
        x-data
        x-on:copy-to-clipboard.window="navigator.clipboard.writeText($event.detail.text)"
        class="grid items-start gap-6 lg:grid-cols-3"
    >
        <div class="space-y-5 lg:col-span-2">
            @if (! $article)
                <p class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-gray-500 dark:border-white/20">
                    أدخل كود المقال في الرابط، مثال: <code dir="ltr">?code=GS-DIG-004</code>
                </p>
            @else
                @php
                    $isAccounts = $article->responsible_dept === 'Accounts'
                        || str_contains(mb_strtolower((string) $article->responsible_dept), 'account');
                    $hasEscalation = filled($article->escalation['when'] ?? null)
                        || filled($article->escalation['instructions'] ?? null)
                        || filled($article->escalation['category'] ?? null);
                @endphp

                {{-- Meta --}}
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <span class="rounded-md bg-primary-50 px-2 py-1 font-mono text-xs font-medium text-primary-700 dark:bg-primary-500/10 dark:text-primary-300" dir="ltr">{{ $article->code }}</span>
                    @if ($article->category)
                        <span class="rounded-md bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-white/5 dark:text-gray-300">{{ $article->category->name }}</span>
                    @endif
                    @if ($article->responsible_dept)
                        <span class="rounded-md bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-white/5 dark:text-gray-300">القسم: {{ $article->responsible_dept }}</span>
                    @endif
                    @if ($article->must_read)
                        <span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">يجب قراءته</span>
                    @endif
                </div>

                {{-- Approved reply: what agents need first --}}
                @if ($article->approved_reply)
                    <section class="rounded-xl border border-primary-200 bg-primary-50/60 p-5 dark:border-primary-500/30 dark:bg-primary-500/10">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-semibold text-primary-800 dark:text-primary-200">الرد المعتمد للعميل</h2>
                            <x-filament::button size="sm" wire:click="copyReply" icon="heroicon-o-clipboard">
                                نسخ الرد
                            </x-filament::button>
                        </div>
                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-900 dark:text-gray-100">{{ $article->approved_reply }}</p>
                    </section>
                @endif

                {{-- Symptoms --}}
                @if ($article->symptoms)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        <h2 class="text-base font-semibold text-gray-950 dark:text-white">الأعراض</h2>
                        <div class="kb-prose prose prose-sm mt-3 max-w-none dark:prose-invert">{!! \App\Support\KbMarkdown::toHtml($article->symptoms) !!}</div>
                    </section>
                @endif

                {{-- Overview --}}
                @if ($article->description)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        <h2 class="text-base font-semibold text-gray-950 dark:text-white">التفاصيل</h2>
                        <div class="kb-prose prose prose-sm mt-3 max-w-none dark:prose-invert">{!! \App\Support\KbMarkdown::toHtml($article->description) !!}</div>
                    </section>
                @endif

                {{-- Steps --}}
                @php
                    $steps = collect($article->steps ?? [])->filter(fn ($s) => filled($s['body'] ?? null));
                @endphp
                @if ($steps->isNotEmpty())
                    <section class="space-y-3">
                        <h2 class="text-base font-semibold text-gray-950 dark:text-white">الخطوات</h2>
                        @foreach ($steps as $step)
                            <div class="flex gap-4 rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-600 text-sm font-semibold text-white">{{ $loop->iteration }}</span>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-medium text-gray-950 dark:text-white">{{ $step['title'] ?? 'خطوة' }}</h3>
                                    <div class="kb-prose prose prose-sm mt-2 max-w-none dark:prose-invert">{!! \App\Support\KbMarkdown::toHtml($step['body']) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif

                {{-- Decision tree --}}
                @if ($article->decisionTree?->is_active)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-semibold text-gray-950 dark:text-white">شجرة القرار</h2>
                            <x-filament::button size="sm" color="gray" wire:click="resetTree">إعادة</x-filament::button>
                        </div>

                        @if ($treeResult)
                            <p class="mt-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-100">{{ $treeResult }}</p>
                        @elseif ($node = $this->currentTreeNode())
                            <p class="mt-4 font-medium">{{ $node['question'] ?? '' }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($node['options'] ?? [] as $option)
                                    <x-filament::button
                                        size="sm"
                                        wire:click="chooseTreeOption('{{ $option['next'] }}')"
                                    >
                                        {{ $option['label'] }}
                                    </x-filament::button>
                                @endforeach
                            </div>
                        @endif
                    </section>
                @endif

                {{-- Internal notes --}}
                @if ($article->internal_notes)
                    <section class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5">
                        <h2 class="text-sm font-semibold text-gray-700 dark:text-gray-300">ملاحظات داخلية (لا تُرسل للعميل)</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-700 dark:text-gray-300">{{ $article->internal_notes }}</p>
                    </section>
                @endif

                {{-- Accounts pre-escalation checklist --}}
                @if ($isAccounts)
                    <details class="group rounded-xl border border-orange-200 bg-orange-50/60 p-4 dark:border-orange-500/30 dark:bg-orange-500/10">
                        <summary class="cursor-pointer select-none font-semibold text-orange-900 dark:text-orange-100">قائمة تذكرة Accounts قبل التصعيد</summary>
                        <ul class="mt-3 list-disc space-y-1 pe-5 ps-5 text-sm text-orange-950 dark:text-orange-50">
                            <li>اسم العميل ورقم الهاتف</li>
                            <li>اسم اللعبة / المنتج</li>
                            <li>الجهاز: PS4 أو PS5</li>
                            <li>نوع الأكونت: Primary أو Secondary</li>
                            <li>وصف المشكلة + لقطات شاشة</li>
                            <li>خطوات استكشاف الأخطاء المنفّذة</li>
                            <li>رقم الأوردر / الفاتورة إن وُجد</li>
                            <li>حالة الضمان</li>
                        </ul>
                        <p class="mt-3 rounded-lg bg-red-50 p-3 text-xs font-medium text-red-800 dark:bg-red-500/10 dark:text-red-200">
                            ممنوع: طلب Password أو 2FA، أو وعد بفك حظر / استبدال قبل مراجعة Accounts.
                        </p>
                    </details>
                @endif

                {{-- Escalation --}}
                @if ($hasEscalation)
                    <details class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        <summary class="cursor-pointer select-none font-semibold text-gray-950 dark:text-white">تعليمات التصعيد</summary>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div><dt class="inline font-medium">متى: </dt><dd class="inline">{{ $article->escalation['when'] ?? '—' }}</dd></div>
                            <div><dt class="inline font-medium">فئة التصعيد: </dt><dd class="inline">{{ \App\Support\EscalationCategory::label($article->escalation['category'] ?? null) }}</dd></div>
                            <div><dt class="inline font-medium">القسم: </dt><dd class="inline">{{ $article->escalation['department'] ?? $article->responsible_dept ?? '—' }}</dd></div>
                            @if (filled($article->escalation['instructions'] ?? null))
                                <div class="whitespace-pre-line">{{ $article->escalation['instructions'] }}</div>
                            @endif
                        </dl>
                    </details>
                @endif

                {{-- Actions --}}
                <div class="flex flex-wrap items-center gap-2 border-t border-gray-200 pt-4 dark:border-white/10">
                    <x-filament::button color="success" wire:click="submitFeedback(true)" icon="heroicon-o-hand-thumb-up" :disabled="$hasReviewed">
                        مفيد
                    </x-filament::button>
                    <x-filament::button color="gray" wire:click="submitFeedback(false)" icon="heroicon-o-hand-thumb-down" :disabled="$hasReviewed">
                        غير مفيد
                    </x-filament::button>
                    @if ($hasReviewed)
                        <span class="text-xs text-gray-500 dark:text-gray-400">قيّمت هذا المقال، وسيُفتح التقييم من جديد بعد تحديثه.</span>
                    @endif
                    <x-filament::button
                        color="{{ $isFavorited ? 'warning' : 'gray' }}"
                        wire:click="toggleFavorite"
                        icon="heroicon-o-star"
                    >
                        {{ $isFavorited ? 'إزالة من المفضلة' : 'إضافة للمفضلة' }}
                    </x-filament::button>

                    <span class="flex-1"></span>

                    @if ($this->crmEscalateUrl())
                        <x-filament::button tag="a" :href="$this->crmEscalateUrl()" target="_blank" icon="heroicon-o-arrow-top-right-on-square">
                            تصعيد CRM
                        </x-filament::button>
                    @endif
                    @if ($this->accountsUrl())
                        <x-filament::button tag="a" :href="$this->accountsUrl()" target="_blank" color="gray" icon="heroicon-o-link">
                            فتح الحسابات
                        </x-filament::button>
                    @endif
                </div>
            @endif
        </div>

        <aside class="space-y-3 lg:sticky lg:top-24">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">شوهد مؤخراً</h3>
            <ul class="space-y-2">
                @foreach ($recentlyViewed as $item)
                    @if ($item->article)
                        <li>
                            <a
                                href="{{ \App\Filament\Agent\Pages\ViewArticle::getUrl() }}?code={{ urlencode($item->article->code) }}"
                                class="block rounded-lg border px-3 py-2 text-sm transition hover:border-primary-500 dark:border-white/10 {{ $item->article->id === $article?->id ? 'border-primary-500 bg-primary-50/50 dark:bg-primary-500/10' : 'border-gray-200' }}"
                            >
                                <span class="font-mono text-xs text-primary-600">{{ $item->article->code }}</span>
                                <span class="mt-0.5 block line-clamp-2">{{ $item->article->title }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </aside>
    </div>
</x-filament-panels::page>

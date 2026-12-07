<x-filament-panels::page>
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <form wire:submit="search" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="fi-fo-field-wrp flex-1" style="width:100%">
                    <label class="fi-fo-field-wrp-label text-sm font-medium text-gray-950 dark:text-white">
                        بحث في قاعدة المعرفة
                    </label>
                    <input
                        type="text"
                        inputmode="search"
                        enterkeyhint="search"
                        autocomplete="off"
                        wire:model="query"
                        placeholder="ابحث بالكود أو العنوان أو الأعراض..."
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white"
                    />
                </div>
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">
                    بحث
                </x-filament::button>
            </form>
        </div>

        <div class="space-y-6" wire:key="agent-hub-results-{{ $resultToken }}" wire:replace>
        @if ($query === '' && $mustRead->isNotEmpty())
            <div class="space-y-3">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white">يجب قراءته (تدريب)</h2>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($mustRead as $article)
                        <a
                            wire:key="must-read-{{ $article->id }}"
                            href="{{ $this->viewArticleUrl($article->code) }}"
                            class="rounded-lg border border-amber-200 bg-amber-50/60 p-4 transition hover:border-amber-400 dark:border-amber-500/30 dark:bg-amber-500/10"
                        >
                            <span class="text-xs font-mono text-amber-800 dark:text-amber-200">{{ $article->code }}</span>
                            <p class="mt-1 font-medium text-gray-950 dark:text-white">{{ $article->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 space-y-3">
                <h2 class="text-lg font-semibold text-gray-950 dark:text-white">
                    {{ $query !== '' ? 'نتائج البحث' : 'مقالات مميزة' }}
                </h2>
                <div class="space-y-2">
                    @forelse ($results as $article)
                        <a
                            wire:key="result-{{ $article->id }}"
                            href="{{ $this->viewArticleUrl($article->code) }}"
                            class="block rounded-lg border border-gray-200 p-4 transition hover:border-primary-500 dark:border-white/10 dark:hover:border-primary-400"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-xs font-mono text-primary-600 dark:text-primary-400">{{ $article->code }}</span>
                                    <p class="mt-1 font-medium text-gray-950 dark:text-white">{{ $article->title }}</p>
                                    @if ($article->category)
                                        <p class="mt-1 text-sm text-gray-500">{{ $article->category->name }}</p>
                                    @endif
                                </div>
                                @if ($article->must_read)
                                    <span class="shrink-0 rounded bg-amber-100 px-2 py-0.5 text-xs text-amber-800">يجب قراءته</span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500">لا توجد نتائج.</p>
                    @endforelse
                </div>
            </div>

            <div class="space-y-3">
                @if ($favorites->isNotEmpty())
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-950 dark:text-white">مفضلتي</h2>
                        <a href="{{ \App\Filament\Agent\Pages\Favorites::getUrl() }}" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">عرض الكل</a>
                    </div>
                    <ul class="space-y-2">
                        @foreach ($favorites as $favorite)
                            <li wire:key="favorite-{{ $favorite->id }}">
                                <a
                                    href="{{ $this->viewArticleUrl($favorite->article->code) }}"
                                    class="block rounded-lg border border-gray-200 px-4 py-2 text-sm hover:border-primary-500 dark:border-white/10"
                                >
                                    <span class="font-mono text-xs text-primary-600">{{ $favorite->article->code }}</span>
                                    <span class="mt-0.5 block line-clamp-2 font-medium text-gray-950 dark:text-white">{{ $favorite->article->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <h2 class="text-lg font-semibold text-gray-950 dark:text-white">التصنيفات</h2>
                <ul class="space-y-2">
                    @foreach ($categories as $category)
                        <li wire:key="category-{{ $category->id }}">
                            <a
                                href="{{ $this->browseCategoryUrl($category->slug) }}"
                                class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium hover:border-primary-500 dark:border-white/10"
                            >
                                <span>{{ $category->name }}</span>
                                <x-filament::icon icon="heroicon-m-chevron-left" class="h-4 w-4 text-gray-400" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        </div>
    </div>
</x-filament-panels::page>
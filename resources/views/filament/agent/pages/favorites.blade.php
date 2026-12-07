<x-filament-panels::page>
    <div class="space-y-4">
        @if ($this->favorites->isEmpty())
            <div class="rounded-xl border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500 dark:border-white/20">
                <p>لا توجد مقالات في مفضلتك بعد.</p>
                <p class="mt-1">افتح أي مقال واضغط «إضافة للمفضلة» في أسفل الصفحة ليظهر هنا.</p>
            </div>
        @else
            <p class="text-sm text-gray-500">{{ $this->favorites->count() }} مقال في المفضلة</p>
            <ul class="space-y-2">
                @foreach ($this->favorites as $favorite)
                    <li wire:key="favorite-{{ $favorite->id }}" class="flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 dark:border-white/10">
                        <a href="{{ $this->viewArticleUrl($favorite->article->code) }}" class="min-w-0 flex-1 hover:text-primary-600">
                            <span class="block font-mono text-xs text-primary-600">{{ $favorite->article->code }}</span>
                            <span class="block font-medium text-gray-950 dark:text-white">{{ $favorite->article->title }}</span>
                            @if ($favorite->article->category)
                                <span class="mt-0.5 block text-sm text-gray-500">{{ $favorite->article->category->name }}</span>
                            @endif
                        </a>
                        <x-filament::button
                            size="sm"
                            color="gray"
                            icon="heroicon-o-trash"
                            wire:click="removeFavorite({{ $favorite->id }})"
                        >
                            إزالة
                        </x-filament::button>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-filament-panels::page>

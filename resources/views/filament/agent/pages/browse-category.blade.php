<x-filament-panels::page>
  <div class="space-y-4">
    @if (! $category)
      <p class="text-sm text-gray-500">التصنيف غير موجود أو غير نشط.</p>
    @else
      <p class="text-sm text-gray-500">{{ $articles->count() }} مقال منشور</p>
      <ul class="space-y-2">
        @foreach ($articles as $article)
          <li>
            <a
              href="{{ $this->viewArticleUrl($article->code) }}"
              class="flex items-center justify-between rounded-lg border border-gray-200 px-4 py-3 hover:border-primary-500 dark:border-white/10"
            >
              <span>
                <span class="block font-mono text-xs text-primary-600">{{ $article->code }}</span>
                <span class="font-medium text-gray-950 dark:text-white">{{ $article->title }}</span>
              </span>
              <x-filament::icon icon="heroicon-m-chevron-left" class="h-4 w-4 text-gray-400" />
            </a>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</x-filament-panels::page>
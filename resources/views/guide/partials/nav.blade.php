<div data-guide-nav>
    <input
        type="search"
        data-guide-search
        placeholder="ابحث في عناوين الدليل..."
        aria-label="ابحث في عناوين الدليل"
        class="mb-4 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"
    >
    @foreach ($groups as $groupKey => $groupLabel)
        <p class="mb-1 mt-4 text-xs font-bold uppercase tracking-wide text-gray-400">{{ $groupLabel }}</p>
        <ul class="space-y-0.5">
            @foreach ($pages as $pageSlug => $pageMeta)
                @if ($pageMeta['group'] === $groupKey)
                    <li data-guide-item>
                        <a
                            href="{{ route('guide.show', $pageSlug) }}"
                            @if ($pageSlug === $slug) aria-current="page" @endif
                            @class([
                                'block rounded-lg px-3 py-1.5 text-sm',
                                'bg-emerald-100 font-semibold text-emerald-900' => $pageSlug === $slug,
                                'text-gray-700 hover:bg-gray-100' => $pageSlug !== $slug,
                            ])
                        >{{ $pageMeta['title'] }}</a>
                    </li>
                @endif
            @endforeach
        </ul>
    @endforeach
</div>

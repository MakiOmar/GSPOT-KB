@php
    use Filament\Facades\Filament;

    $user = auth()->user();
    $agentUrl = \App\Filament\Agent\Pages\AgentHub::getUrl(panel: 'agent');
    $adminPanel = Filament::getPanel('admin');
    $canAdmin = $user?->canAccessPanel($adminPanel);
    $groups = config('guide.groups');
    $audiences = config('guide.audiences');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $meta['title'] }} | دليل قاعدة المعرفة</title>
    @vite('resources/css/guide.css')
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">
    <header class="no-print sticky top-0 z-20 border-b border-gray-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('guide.show') }}" class="text-lg font-bold text-emerald-700">دليل قاعدة المعرفة · Games Spot</a>
            <div class="flex items-center gap-2 text-sm">
                <a href="{{ $agentUrl }}" class="rounded-lg bg-emerald-600 px-3 py-1.5 font-medium text-white hover:bg-emerald-700">افتح لوحة الموظف</a>
                @if ($canAdmin)
                    <a href="{{ $adminPanel->getUrl() }}" class="rounded-lg border border-gray-300 px-3 py-1.5 font-medium hover:bg-gray-100">لوحة الإدارة</a>
                @endif
            </div>
        </div>
    </header>

    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-6 lg:grid-cols-[18rem_minmax(0,1fr)]">
        <aside class="no-print">
            <details class="rounded-xl border border-gray-200 bg-white p-4 lg:hidden">
                <summary class="cursor-pointer font-semibold">قائمة صفحات الدليل</summary>
                <div class="mt-3">@include('guide.partials.nav')</div>
            </details>
            <div class="sticky top-20 hidden max-h-[calc(100vh-6rem)] overflow-y-auto rounded-xl border border-gray-200 bg-white p-4 lg:block">
                @include('guide.partials.nav')
            </div>
        </aside>

        <main class="print-full min-w-0">
            <nav class="no-print mb-3 text-sm text-gray-500" aria-label="مسار الصفحة">
                <a href="{{ route('guide.show') }}" class="hover:underline">الدليل</a>
                <span class="mx-1">/</span>
                <span>{{ $groups[$meta['group']] }}</span>
            </nav>

            <h1 class="text-3xl font-bold leading-tight">{{ $meta['title'] }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-full bg-emerald-100 px-3 py-1 font-medium text-emerald-800">لمن؟ {{ $audiences[$meta['audience']] }}</span>
                <span class="rounded-full bg-gray-200 px-3 py-1 text-gray-700">آخر تحديث: {{ $meta['updated'] }}</span>
            </div>
            <p class="mt-4 text-lg text-gray-600">{{ $meta['summary'] }}</p>

            <article class="guide-prose mt-8 space-y-8">
                @yield('content')
            </article>

            <footer class="no-print mt-12 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-6">
                @if ($previous)
                    <a href="{{ route('guide.show', $previous) }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm hover:bg-gray-100">
                        السابق: {{ $pages[$previous]['title'] }}
                    </a>
                @else
                    <span></span>
                @endif
                @if ($next)
                    <a href="{{ route('guide.show', $next) }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                        الخطوة التالية: {{ $pages[$next]['title'] }}
                    </a>
                @endif
            </footer>
        </main>
    </div>

    <script>
        document.querySelectorAll('[data-guide-search]').forEach(function (input) {
            input.addEventListener('input', function () {
                var q = input.value.trim().toLowerCase();
                var scope = input.closest('[data-guide-nav]');
                scope.querySelectorAll('[data-guide-item]').forEach(function (li) {
                    li.hidden = q !== '' && li.textContent.toLowerCase().indexOf(q) === -1;
                });
            });
        });
    </script>
</body>
</html>

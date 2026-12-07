@php
    $styles = [
        'question' => 'font-medium text-gray-950 dark:text-white',
        'answer' => 'text-primary-700 dark:text-primary-300',
        'result' => 'rounded-md bg-emerald-50 px-2 py-1 text-emerald-900 dark:bg-emerald-500/10 dark:text-emerald-100',
        'loop' => 'text-amber-700 dark:text-amber-300',
        'missing' => 'text-red-700 dark:text-red-300',
    ];
    $prefixes = [
        'question' => 'سؤال: ',
        'answer' => 'إجابة: ',
        'result' => 'النتيجة: ',
        'loop' => '',
        'missing' => '',
    ];
@endphp

<div class="space-y-4 text-sm">
    @if ($outline['lines'] === [])
        <p class="text-gray-500">لا توجد خطوات بعد.</p>
    @else
        <ul class="space-y-1.5">
            @foreach ($outline['lines'] as $line)
                <li style="padding-inline-start: {{ $line['depth'] * 1.25 }}rem">
                    <span class="{{ $styles[$line['kind']] }}">{{ $prefixes[$line['kind']] }}{{ $line['text'] !== '' ? $line['text'] : '(بدون نص)' }}</span>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($outline['unreachable'] !== [])
        <div class="rounded-lg bg-amber-50 p-3 text-amber-900 dark:bg-amber-500/10 dark:text-amber-100">
            <p class="font-medium">خطوات لا يصل إليها الموظف (لا توجد إجابة تشير إليها):</p>
            <ul class="mt-1 list-disc ps-5">
                @foreach ($outline['unreachable'] as $label)
                    <li>{{ $label }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

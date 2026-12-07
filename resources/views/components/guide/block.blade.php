@props(['heading', 'tone' => 'default'])

@php
    $tones = [
        'default' => 'border-gray-200 bg-white',
        'goal' => 'border-emerald-200 bg-emerald-50',
        'mistakes' => 'border-amber-200 bg-amber-50',
        'result' => 'border-sky-200 bg-sky-50',
    ];
@endphp

<section {{ $attributes->class(['guide-card rounded-2xl border p-6', $tones[$tone] ?? $tones['default']]) }}>
    <h2 class="mb-4 text-xl font-bold">{{ $heading }}</h2>
    <div class="space-y-4">
        {{ $slot }}
    </div>
</section>

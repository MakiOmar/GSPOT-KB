@props(['type' => 'tip'])

@php
    $map = [
        'tip' => ['نصيحة', 'border-sky-300 bg-sky-50 text-sky-900'],
        'warn' => ['انتبه', 'border-amber-300 bg-amber-50 text-amber-900'],
        'do' => ['افعل', 'border-emerald-300 bg-emerald-50 text-emerald-900'],
        'dont' => ['لا تفعل', 'border-red-300 bg-red-50 text-red-900'],
    ];
    [$label, $classes] = $map[$type] ?? $map['tip'];
@endphp

<div {{ $attributes->class(['rounded-xl border-s-4 p-4 text-sm', $classes]) }}>
    <p class="mb-1 font-bold">{{ $label }}</p>
    <div class="space-y-1">{{ $slot }}</div>
</div>

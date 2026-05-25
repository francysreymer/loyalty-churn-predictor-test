@props(['tier'])

@php
    $styles = match ($tier) {
        'Bronze' => 'bg-amber-50 text-amber-800 ring-amber-200/60',
        'Silver' => 'bg-slate-100 text-slate-700 ring-slate-200/60',
        'Gold' => 'bg-yellow-50 text-yellow-800 ring-yellow-200/60',
        'Platinum' => 'bg-violet-50 text-violet-800 ring-violet-200/60',
        default => 'bg-slate-100 text-slate-700 ring-slate-200/60',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {$styles}"]) }}>
    {{ $tier }}
</span>

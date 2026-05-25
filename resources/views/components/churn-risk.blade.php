@props(['probability'])

@php
    $value = (float) $probability;
    $percent = round($value * 100, 1);
    $width = min(100, max(0, $percent));

    [$barColor, $textColor] = match (true) {
        $value >= 0.7 => ['bg-red-500', 'text-red-700'],
        $value >= 0.4 => ['bg-amber-400', 'text-amber-700'],
        default => ['bg-emerald-500', 'text-emerald-700'],
    };
@endphp

<div class="min-w-[6rem]">
    <p class="text-xs font-semibold {{ $textColor }}">{{ number_format($percent, 1) }}%</p>
    <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $width }}%"></div>
    </div>
</div>

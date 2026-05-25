@props(['label', 'value', 'hint' => null])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5']) }}>
    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
    @if ($hint)
        <p class="mt-0.5 text-xs text-slate-400">{{ $hint }}</p>
    @endif
    <p @class(['text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl', 'mt-2' => $hint === null, 'mt-1' => $hint !== null])>{{ $value }}</p>
</div>

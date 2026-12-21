@props(['label', 'value', 'icon' => 'fa-solid fa-chart-simple', 'hint' => null, 'tone' => 'emerald'])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'sky' => 'bg-sky-50 text-sky-600',
        'rose' => 'bg-rose-50 text-rose-600',
        'lime' => 'bg-lime-50 text-lime-600',
        'violet' => 'bg-violet-50 text-violet-600',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 truncate text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg {{ $tones[$tone] ?? $tones['emerald'] }}">
            <i class="{{ $icon }}" aria-hidden="true"></i>
        </div>
    </div>
</div>

@props(['label', 'value', 'icon' => 'fa-solid fa-chart-simple', 'hint' => null, 'tone' => 'emerald'])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-hairline bg-white p-6 shadow-soft']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[13px] font-medium text-muted">{{ $label }}</p>
            <p class="mt-3 truncate text-[30px] font-medium leading-none tracking-tight tabular-nums text-ink sm:text-[34px]">{{ $value }}</p>
            @if ($hint)
                <p class="mt-2.5 text-[13px] leading-relaxed text-muted">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-base text-forest-deep">
            <i class="{{ $icon }}" aria-hidden="true"></i>
        </div>
    </div>
</div>

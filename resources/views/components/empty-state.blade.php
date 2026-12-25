@props(['icon' => 'fa-solid fa-seedling', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-hairline-strong bg-white px-6 py-12 text-center shadow-soft']) }}>
    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-butter text-lg text-forest-deep">
        <i class="{{ $icon }}" aria-hidden="true"></i>
    </span>
    <h3 class="mt-4 text-[16px] font-semibold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-[13.5px] leading-relaxed text-muted">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>

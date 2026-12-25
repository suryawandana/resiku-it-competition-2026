@props(['label', 'classes' => 'bg-muted-pill text-ink ring-hairline-strong'])

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    {{ $label }}
</span>

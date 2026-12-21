@props(['label', 'classes' => 'bg-slate-100 text-slate-700 ring-slate-500/20'])

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    {{ $label }}
</span>

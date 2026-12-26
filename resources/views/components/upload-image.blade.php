@props(['path' => null, 'alt' => '', 'icon' => 'fa-solid fa-image'])

@if ($path)
    <img src="{{ asset('uploads/'.$path) }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center bg-butter text-lg text-forest-deep']) }}>
        <i class="{{ $icon }}" aria-hidden="true"></i>
    </span>
@endif

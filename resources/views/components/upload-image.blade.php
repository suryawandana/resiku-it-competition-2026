@props(['path' => null, 'alt' => '', 'icon' => 'image'])

@if ($path)
    <img src="{{ asset('uploads/'.$path) }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center bg-butter text-forest-deep']) }}>
        <x-icon :name="$icon" class="h-5 w-5" />
    </span>
@endif

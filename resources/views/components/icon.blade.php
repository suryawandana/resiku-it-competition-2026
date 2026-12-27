@props(['name', 'class' => 'h-5 w-5'])

@php
    $iconName = preg_replace('/[^a-z0-9-]/', '', strtolower((string) $name));
    $path = public_path("assets/icons/{$iconName}.svg");

    if ($iconName === '' || ! is_file($path)) {
        $path = public_path('assets/icons/info.svg');
    }

    $svg = is_file($path) ? file_get_contents($path) : '';
    $svg = preg_replace(
        '/<svg\b([^>]*)>/',
        '<svg$1 class="'.e(trim($class)).' inline-block shrink-0 align-[-0.125em]" aria-hidden="true" focusable="false">',
        $svg,
        1,
    );
@endphp

{!! $svg !!}

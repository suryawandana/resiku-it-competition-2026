@props(['name', 'class' => 'h-5 w-5'])

@php
    $map = [
        'alert' => 'fa-solid fa-triangle-exclamation',
        'arrow-left' => 'fa-solid fa-arrow-left',
        'arrow-right' => 'fa-solid fa-arrow-right',
        'bag' => 'fa-solid fa-bag-shopping',
        'calendar' => 'fa-solid fa-calendar-days',
        'cart' => 'fa-solid fa-cart-shopping',
        'chair' => 'fa-solid fa-chair',
        'check' => 'fa-solid fa-check',
        'check-circle' => 'fa-solid fa-circle-check',
        'clock' => 'fa-solid fa-clock',
        'coins' => 'fa-solid fa-coins',
        'dashboard' => 'fa-solid fa-table-cells-large',
        'edit' => 'fa-solid fa-pen-to-square',
        'eye' => 'fa-solid fa-eye',
        'gift' => 'fa-solid fa-gift',
        'home' => 'fa-solid fa-house',
        'info' => 'fa-solid fa-circle-info',
        'leaf' => 'fa-solid fa-leaf',
        'list' => 'fa-solid fa-list-ul',
        'logout' => 'fa-solid fa-arrow-right-from-bracket',
        'map-pin' => 'fa-solid fa-location-dot',
        'plus' => 'fa-solid fa-plus',
        'recycle' => 'fa-solid fa-recycle',
        'star' => 'fa-solid fa-star',
        'swap' => 'fa-solid fa-right-left',
        'tag' => 'fa-solid fa-tags',
        'trash' => 'fa-solid fa-trash-can',
        'tree' => 'fa-solid fa-tree',
        'trophy' => 'fa-solid fa-trophy',
        'users' => 'fa-solid fa-users',
        'x' => 'fa-solid fa-xmark',
    ];

    $size = 'text-base';
    if (preg_match('/\bh-3(\.5)?\b/', $class)) {
        $size = 'text-xs';
    } elseif (preg_match('/\bh-4\b/', $class)) {
        $size = 'text-sm';
    } elseif (preg_match('/\bh-5\b/', $class)) {
        $size = 'text-lg';
    } elseif (preg_match('/\bh-6\b/', $class)) {
        $size = 'text-2xl';
    }

    $extraClasses = collect(preg_split('/\s+/', trim($class)))
        ->reject(fn (string $token): bool => (bool) preg_match('/^[hw]-[\d.]+$/', $token))
        ->implode(' ');

    $iconClass = $map[$name] ?? 'fa-solid fa-circle-info';
@endphp

<i {{ $attributes->merge(['class' => trim("{$iconClass} {$size} {$extraClasses}")]) }} aria-hidden="true"></i>

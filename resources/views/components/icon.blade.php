@props(['name', 'class' => 'h-5 w-5'])

@php
    $map = [
        'home' => 'fa-solid fa-house',
        'recycle' => 'fa-solid fa-recycle',
        'list' => 'fa-solid fa-list-ul',
        'gift' => 'fa-solid fa-gift',
        'swap' => 'fa-solid fa-right-left',
        'calendar' => 'fa-solid fa-calendar-days',
        'coins' => 'fa-solid fa-coins',
        'dashboard' => 'fa-solid fa-table-cells-large',
        'check-circle' => 'fa-solid fa-circle-check',
        'tag' => 'fa-solid fa-tags',
        'users' => 'fa-solid fa-users',
        'logout' => 'fa-solid fa-arrow-right-from-bracket',
        'globe' => 'fa-solid fa-globe',
        'plus' => 'fa-solid fa-plus',
        'arrow-left' => 'fa-solid fa-arrow-left',
        'arrow-right' => 'fa-solid fa-arrow-right',
        'map-pin' => 'fa-solid fa-location-dot',
        'clock' => 'fa-solid fa-clock',
        'sparkles' => 'fa-solid fa-wand-magic-sparkles',
        'star' => 'fa-solid fa-star',
        'edit' => 'fa-solid fa-pen-to-square',
        'trash' => 'fa-solid fa-trash-can',
        'eye' => 'fa-solid fa-eye',
        'x' => 'fa-solid fa-xmark',
        'check' => 'fa-solid fa-check',
        'info' => 'fa-solid fa-circle-info',
        'alert' => 'fa-solid fa-triangle-exclamation',
        'leaf' => 'fa-solid fa-leaf',
        'tree' => 'fa-solid fa-tree',
        'trophy' => 'fa-solid fa-trophy',
        'chair' => 'fa-solid fa-chair',
        'hand' => 'fa-solid fa-hand',
        'cart' => 'fa-solid fa-cart-shopping',
        'receipt' => 'fa-solid fa-receipt',
        'wallet' => 'fa-solid fa-wallet',
        'money' => 'fa-solid fa-money-bill-wave',
        'qr' => 'fa-solid fa-qrcode',
        'bank' => 'fa-solid fa-building-columns',
        'store' => 'fa-solid fa-store',
        'truck' => 'fa-solid fa-truck-fast',
        'bag' => 'fa-solid fa-bag-shopping',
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

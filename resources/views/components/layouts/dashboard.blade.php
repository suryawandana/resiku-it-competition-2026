@props(['title' => 'Dashboard'])

@php
    $user = auth()->user();

    $userMenu = [
        ['route' => 'user.dashboard', 'active' => 'user.dashboard', 'label' => 'Beranda', 'icon' => 'home'],
        ['route' => 'deposits.create', 'active' => 'deposits.create', 'label' => 'Setor Sampah', 'icon' => 'plus'],
        ['route' => 'deposits.index', 'active' => 'deposits.index|deposits.show', 'label' => 'Riwayat Setoran', 'icon' => 'list'],
        ['route' => 'rewards.index', 'active' => 'rewards.index', 'label' => 'Katalog Hadiah', 'icon' => 'gift'],
        ['route' => 'redemptions.index', 'active' => 'redemptions.index', 'label' => 'Penukaran Saya', 'icon' => 'swap'],
        ['route' => 'purchases.index', 'active' => 'purchases.index|purchases.show', 'label' => 'Pembelian Saya', 'icon' => 'cart'],
        ['route' => 'events.index', 'active' => 'events.index|events.show', 'label' => 'Event Komunitas', 'icon' => 'calendar'],
        ['route' => 'points.index', 'active' => 'points.index', 'label' => 'Riwayat Poin', 'icon' => 'coins'],
        ['route' => 'profile.edit', 'active' => 'profile.edit', 'label' => 'Pengaturan', 'icon' => 'gear'],
    ];

    $adminMenu = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard'],
        ['route' => 'admin.deposits.index', 'active' => 'admin.deposits.*', 'label' => 'Verifikasi Setoran', 'icon' => 'recycle'],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'label' => 'Kategori Sampah', 'icon' => 'tag'],
        ['route' => 'admin.rewards.index', 'active' => 'admin.rewards.*', 'label' => 'Katalog Hadiah', 'icon' => 'gift'],
        ['route' => 'admin.redemptions.index', 'active' => 'admin.redemptions.*', 'label' => 'Penukaran Poin', 'icon' => 'swap'],
        ['route' => 'admin.purchases.index', 'active' => 'admin.purchases.*', 'label' => 'Pembelian Produk', 'icon' => 'cart'],
        ['route' => 'admin.events.index', 'active' => 'admin.events.*', 'label' => 'Event Komunitas', 'icon' => 'calendar'],
        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'label' => 'Pengguna', 'icon' => 'users'],
        ['route' => 'profile.edit', 'active' => 'profile.edit', 'label' => 'Pengaturan', 'icon' => 'gear'],
    ];

    $menu = $user->isAdmin() ? $adminMenu : $userMenu;
@endphp

<!DOCTYPE html>
<html lang="id" data-timezone="{{ user_timezone() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Resiku</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <x-flash />

    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-ink/40 lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-forest transition-transform duration-200 lg:inset-y-3 lg:left-3 lg:translate-x-0 lg:rounded-3xl lg:border lg:border-hairline lg:shadow-soft">
        <div class="flex h-16 items-center justify-between px-5">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-butter text-forest-deep shadow-sm">
                    <x-icon name="leaf" class="h-4 w-4" />
                </span>
                <span class="text-lg font-semibold tracking-tight text-white">Resi<span class="text-butter">ku</span></span>
            </a>
            <button type="button" id="sidebar-close" onclick="document.getElementById('sidebar').classList.add('-translate-x-full');document.getElementById('sidebar-overlay').classList.add('hidden')" class="rounded-full p-1.5 text-white/80 hover:bg-white/10 hover:text-white lg:hidden">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <div class="mx-4 mt-1 inline-flex items-center gap-2 rounded-full bg-muted-pill px-3 py-1.5 text-[10.5px] font-semibold uppercase tracking-[0.14em] text-muted">
            <span class="h-1.5 w-1.5 rounded-full bg-forest"></span>
            {{ $user->isAdmin() ? 'Panel Administrator' : 'Panel Pengguna' }}
        </div>

        <nav class="mt-3 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
            @foreach ($menu as $item)
                @php $isActive = request()->routeIs(...explode('|', $item['active'])); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-full px-3.5 py-2.5 text-sm font-semibold transition {{ $isActive ? 'bg-muted-pill text-forest-deep' : 'text-white hover:bg-forest-deep' }}">
                    <x-icon :name="$item['icon']" class="h-5 w-5 {{ $isActive ? 'text-forest' : 'text-white' }}" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-3">
            <div class="mt-2 flex items-center gap-3 rounded-2xl bg-muted-pill p-2.5">
                @if ($user->avatar)
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-inset ring-hairline-strong/60">
                @else
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-butter text-sm font-semibold text-forest-deep ring-1 ring-inset ring-hairline-strong/60">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold text-ink">{{ $user->name }}</p>
                    <p class="truncate text-[11.5px] text-muted">{{ $user->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-confirm-title="Keluar Akun" data-confirm="Anda yakin ingin keluar dari akun ini?" data-confirm-action="Ya, Keluar" data-confirm-tone="danger">
                    @csrf
                    <button type="submit" class="rounded-full p-1.5 text-muted transition hover:bg-white hover:text-ink" title="Keluar">
                        <x-icon name="logout" class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-[17.5rem]">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-hairline bg-canvas px-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" id="sidebar-toggle" class="rounded-full border border-hairline bg-white p-2 text-muted hover:bg-muted-pill lg:hidden">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <h1 class="truncate text-[20px] font-semibold tracking-tight text-ink sm:text-[24px]">{{ $title }}</h1>
            </div>

            <div class="flex items-center gap-3">
                @unless ($user->isAdmin())
                    <a href="{{ route('points.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-butter px-3.5 py-1.5 text-[13px] font-semibold tabular-nums text-forest-deep transition hover:bg-[#F4E7BE]">
                        <x-icon name="coins" class="h-4 w-4" />
                        {{ number_format($user->points, 0, ',', '.') }} poin
                    </a>
                @endunless
                <div class="hidden items-center gap-2.5 sm:flex">
                    @if ($user->avatar)
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover">
                    @else
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-forest text-sm font-semibold text-white">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="leading-tight">
                        <p class="max-w-[10rem] truncate text-[13px] font-semibold text-ink">{{ $user->name }}</p>
                        <p class="text-[11.5px] text-muted">{{ $user->role->label() }}</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            {{ $slot }}
        </main>
    </div>

    <x-confirm-modal />
</body>
</html>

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
    ];

    $menu = $user->isAdmin() ? $adminMenu : $userMenu;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Resiku</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <x-flash />

    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-emerald-950 text-emerald-100 transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-16 items-center justify-between px-5">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-emerald-950 shadow-sm">
                    <x-icon name="leaf" class="h-5 w-5" />
                </span>
                <span class="text-lg font-bold tracking-tight text-white">Resi<span class="text-lime-300">ku</span></span>
            </a>
            <button type="button" id="sidebar-close" onclick="document.getElementById('sidebar').classList.add('-translate-x-full');document.getElementById('sidebar-overlay').classList.add('hidden')" class="rounded-lg p-1.5 text-emerald-200 hover:bg-white/10 lg:hidden">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <div class="mx-5 mt-2 rounded-xl bg-white/5 px-3 py-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/80 ring-1 ring-white/10">
            {{ $user->isAdmin() ? 'Panel Administrator' : 'Panel Pengguna' }}
        </div>

        <nav class="mt-4 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
            @foreach ($menu as $item)
                @php $isActive = request()->routeIs(...explode('|', $item['active'])); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-emerald-500/20 text-white ring-1 ring-emerald-400/30' : 'text-emerald-100/75 hover:bg-white/5 hover:text-white' }}">
                    <x-icon :name="$item['icon']" class="h-5 w-5 {{ $isActive ? 'text-lime-300' : 'text-emerald-300/70' }}" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-emerald-100/75 hover:bg-white/5 hover:text-white">
                <x-icon name="globe" class="h-5 w-5 text-emerald-300/70" />
                Lihat Situs
            </a>
            <div class="mt-2 flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5 ring-1 ring-white/10">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-lime-300 to-emerald-400 text-sm font-bold text-emerald-950">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-emerald-300/70">{{ $user->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-confirm-title="Keluar Akun" data-confirm="Anda yakin ingin keluar dari akun ini?" data-confirm-action="Ya, Keluar" data-confirm-tone="danger">
                    @csrf
                    <button type="submit" class="rounded-lg p-1.5 text-emerald-200/70 hover:bg-white/10 hover:text-white" title="Keluar">
                        <x-icon name="logout" class="h-5 w-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/85 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" id="sidebar-toggle" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <h1 class="truncate text-lg font-bold tracking-tight text-slate-900">{{ $title }}</h1>
            </div>

            <div class="flex items-center gap-3">
                @unless ($user->isAdmin())
                    <a href="{{ route('points.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/15 hover:bg-emerald-100">
                        <x-icon name="coins" class="h-4 w-4" />
                        {{ number_format($user->points, 0, ',', '.') }} poin
                    </a>
                @endunless
                <div class="hidden items-center gap-2 sm:flex">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <p class="max-w-[10rem] truncate text-sm font-semibold text-slate-800">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->role->label() }}</p>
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

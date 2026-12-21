@props(['title' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — Resiku' : 'Resiku — Bank Sampah Digital' }}</title>
    <meta name="description" content="Resiku menghubungkan masyarakat, bank sampah, dan komunitas untuk mengubah sampah menjadi poin yang dapat ditukarkan dengan produk daur ulang.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    <x-flash />

    <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-white/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-sm shadow-emerald-600/30">
                    <x-icon name="leaf" class="h-5 w-5" />
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900">Resi<span class="text-emerald-600">ku</span></span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ route('home') }}#cara-kerja" class="hover:text-emerald-700">Cara Kerja</a>
                <a href="{{ route('home') }}#kategori" class="hover:text-emerald-700">Kategori Sampah</a>
                <a href="{{ route('home') }}#hadiah" class="hover:text-emerald-700">Katalog Hadiah</a>
                <a href="{{ route('home') }}#event" class="hover:text-emerald-700">Event Komunitas</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 text-white">
                    <x-icon name="leaf" class="h-4 w-4" />
                </span>
                <span class="font-semibold text-slate-700">Resiku</span>
                <span class="hidden sm:inline">· Bank Sampah Digital</span>
            </div>
            <p>&copy; {{ date('Y') }} Resiku — Empowering Innovation Through Technology</p>
        </div>
    </footer>

    <x-confirm-modal />
</body>
</html>

@props(['title' => null])

<!DOCTYPE html>
<html lang="id" data-timezone="{{ user_timezone() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — Resiku' : 'Resiku — Bank Sampah Digital' }}</title>
    <meta name="description" content="Resiku menghubungkan masyarakat, bank sampah, dan komunitas untuk mengubah sampah menjadi poin yang dapat ditukarkan dengan produk daur ulang.">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <x-flash />

    <header class="sticky top-0 z-40 border-b border-hairline bg-canvas">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 whitespace-nowrap">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-forest text-white shadow-sm shadow-forest/20">
                    <x-icon name="leaf" class="h-4 w-4" />
                </span>
                <span class="text-lg font-semibold tracking-tight text-ink">Resi<span class="text-forest">ku</span></span>
            </a>

            <nav class="hidden items-center gap-6 whitespace-nowrap text-[13px] font-medium text-muted lg:flex xl:gap-8 xl:text-[13.5px]">
                <a href="{{ route('home') }}#cara-kerja" class="transition hover:text-forest-deep">Cara Kerja</a>
                <a href="{{ route('home') }}#kategori" class="transition hover:text-forest-deep">Kategori Sampah</a>
                <a href="{{ route('home') }}#hadiah" class="transition hover:text-forest-deep">Katalog Hadiah</a>
                <a href="{{ route('home') }}#event" class="transition hover:text-forest-deep">Event Komunitas</a>
                <a href="{{ route('home') }}#lokasi" class="transition hover:text-forest-deep">Lokasi</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 whitespace-nowrap">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2 text-[13.5px] font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-[13.5px] font-semibold text-ink transition hover:bg-muted-pill">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-forest px-5 py-2 text-[13.5px] font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-hairline bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-[13px] text-muted sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-forest text-white">
                    <x-icon name="leaf" class="h-3.5 w-3.5" />
                </span>
                <span class="font-semibold text-ink">Resiku</span>
                <span class="hidden sm:inline">· Bank Sampah Digital</span>
            </div>
            <p>&copy; {{ date('Y') }} Resiku</p>
        </div>
    </footer>

    <x-confirm-modal />
</body>
</html>

@props(['title' => null])

<!DOCTYPE html>
<html lang="id" data-timezone="{{ user_timezone() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — Resiku' : 'Resiku' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <x-flash />

    <div class="flex min-h-screen">
        <aside class="relative hidden w-[44%] flex-col justify-between border-r border-hairline bg-butter p-12 text-ink lg:flex">
            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest text-white shadow-sm shadow-forest/20">
                    <x-icon name="leaf" class="h-5 w-5" />
                </span>
                <span class="text-xl font-semibold tracking-tight text-ink">Resi<span class="text-forest">ku</span></span>
            </a>

            <div class="relative max-w-md">
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-forest-deep ring-1 ring-inset ring-hairline">
                    <x-icon name="leaf" class="h-3.5 w-3.5" /> Lingkungan &amp; Keberlanjutan
                </span>
                <h2 class="mt-6 text-[40px] font-semibold leading-[1.12] tracking-tight text-ink">
                    Ubah sampah jadi poin,<br>poin jadi <span class="text-forest">manfaat.</span>
                </h2>
                <p class="mt-4 text-[15px] leading-relaxed text-muted">
                    Setor sampah di bank sampah terdekat, kumpulkan poin, ikuti aksi lingkungan, dan tukarkan dengan furnitur daur ulang.
                </p>

                <ul class="mt-9 space-y-3 text-sm text-ink">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-forest"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Poin transparan untuk setiap setoran sampah
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-forest"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Event komunitas penghijauan dengan reward poin
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-forest"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Katalog furnitur dan produk olahan sampah
                    </li>
                </ul>
            </div>

            <p class="relative text-[13px] text-muted">Resiku</p>
        </aside>

        <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-muted hover:text-forest-deep lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-forest text-white">
                        <x-icon name="leaf" class="h-4 w-4" />
                    </span>
                    <span class="font-semibold text-ink">Resiku</span>
                </a>

                <div class="rounded-3xl border border-hairline bg-white p-6 shadow-soft sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    <x-confirm-modal />
</body>
</html>

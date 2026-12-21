@props(['title' => null])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — Resiku' : 'Resiku' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <x-flash />

    <div class="flex min-h-screen">
        <aside class="relative hidden w-[46%] flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-800 p-12 text-white lg:flex">
            <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-teal-400/20 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20">
                    <x-icon name="leaf" class="h-6 w-6 text-lime-300" />
                </span>
                <span class="text-2xl font-bold tracking-tight">Resiku</span>
            </a>

            <div class="relative max-w-md">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-lime-200 ring-1 ring-white/15">
                    <x-icon name="leaf" class="h-3.5 w-3.5" /> Lingkungan &amp; Keberlanjutan
                </span>
                <h2 class="mt-5 text-4xl font-bold leading-tight tracking-tight">
                    Ubah sampah jadi poin,<br>poin jadi <span class="text-lime-300">manfaat.</span>
                </h2>
                <p class="mt-4 text-base leading-relaxed text-emerald-100/80">
                    Setor sampah di bank sampah terdekat, kumpulkan poin, ikuti aksi lingkungan, dan tukarkan dengan furnitur daur ulang.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-emerald-50">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-lime-400/20 text-lime-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Poin transparan untuk setiap setoran sampah
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-lime-400/20 text-lime-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Event komunitas penghijauan dengan reward poin
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-lime-400/20 text-lime-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Katalog furnitur dan produk olahan sampah
                    </li>
                </ul>
            </div>

            <p class="relative text-sm text-emerald-200/70">Empowering Innovation Through Technology</p>
        </aside>

        <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-emerald-700 lg:hidden">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 text-white">
                        <x-icon name="leaf" class="h-4 w-4" />
                    </span>
                    <span class="font-bold text-slate-900">Resiku</span>
                </a>

                {{ $slot }}
            </div>
        </main>
    </div>

    <x-confirm-modal />
</body>
</html>

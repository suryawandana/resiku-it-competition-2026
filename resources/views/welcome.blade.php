<x-layouts.public>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-800 text-white">
        <div class="pointer-events-none absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-lime-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 left-1/4 h-[26rem] w-[26rem] rounded-full bg-teal-400/20 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 pb-24 pt-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pb-28 lg:pt-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-lime-200 ring-1 ring-inset ring-white/15">
                    <x-icon name="leaf" class="h-3.5 w-3.5" /> Subtema Lingkungan &amp; Keberlanjutan
                </span>
                <h1 class="mt-6 text-4xl font-bold leading-[1.1] tracking-tight sm:text-5xl lg:text-6xl">
                    Ubah sampah jadi poin,<br>
                    poin jadi <span class="bg-gradient-to-r from-lime-300 to-emerald-300 bg-clip-text text-transparent">manfaat.</span>
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-emerald-100/85 sm:text-lg">
                    Resiku adalah bank sampah digital yang menghubungkan masyarakat, pengelola bank sampah, dan komunitas lingkungan. Setor sampah, dapatkan poin, ikuti aksi penghijauan, lalu tukarkan poin dengan furnitur daur ulang.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-lime-400/20 transition hover:bg-lime-300">
                            Buka Dashboard
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-lime-400/20 transition hover:bg-lime-300">
                            Mulai Setor Sampah
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-inset ring-white/20 transition hover:bg-white/15">
                            Sudah punya akun? Masuk
                        </a>
                    @endauth
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-emerald-100/75">
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-lime-300" /> Poin transparan</span>
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-lime-300" /> Event komunitas</span>
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-lime-300" /> Produk daur ulang</span>
                </div>
            </div>

            {{-- Illustration card --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="relative rounded-3xl border border-white/15 bg-white/10 p-6 shadow-2xl backdrop-blur">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-emerald-200/70">Saldo Poin Anda</p>
                            <p class="mt-1 text-4xl font-bold tracking-tight">2.450 <span class="text-lg font-semibold text-lime-300">poin</span></p>
                        </div>
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-lime-400/20 text-2xl text-lime-300"><x-icon name="coins" class="h-7 w-7" /></span>
                    </div>

                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-3 rounded-2xl bg-white/10 p-3.5 ring-1 ring-inset ring-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-400/20 text-base text-emerald-200"><x-icon name="recycle" class="h-5 w-5" /></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold">Setor Botol Plastik · 4,5 kg</p>
                                <p class="text-xs text-emerald-200/70">Disetujui admin · hari ini</p>
                            </div>
                            <span class="text-sm font-bold text-lime-300">+2.250</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl bg-white/10 p-3.5 ring-1 ring-inset ring-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-lime-400/20 text-base text-lime-200"><x-icon name="tree" class="h-5 w-5" /></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold">Event Tanam 200 Pohon</p>
                                <p class="text-xs text-emerald-200/70">Kehadiran tercatat</p>
                            </div>
                            <span class="text-sm font-bold text-lime-300">+300</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl bg-white/10 p-3.5 ring-1 ring-inset ring-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-400/20 text-base text-teal-200"><x-icon name="chair" class="h-5 w-5" /></span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold">Tukar Kursi Anyaman Ban Bekas</p>
                                <p class="text-xs text-emerald-200/70">Menunggu diproses</p>
                            </div>
                            <span class="text-sm font-bold text-rose-300">−2.500</span>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl bg-emerald-950/50 p-4 ring-1 ring-inset ring-white/10">
                        <div class="flex items-center justify-between text-xs text-emerald-200/80">
                            <span>Target hadiah berikutnya</span>
                            <span class="font-semibold text-lime-300">2.450 / 3.200</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full w-[76%] rounded-full bg-gradient-to-r from-lime-400 to-emerald-400"></div>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-4 hidden rotate-[-5deg] rounded-2xl bg-white px-4 py-3 text-slate-800 shadow-xl sm:block">
                    <p class="text-xs text-slate-500">Sampah terserap</p>
                    <p class="text-lg font-bold text-emerald-700">{{ number_format($stats['waste_kg'], 1, ',', '.') }} kg</p>
                </div>
                <div class="absolute -bottom-5 -right-3 hidden rotate-[5deg] rounded-2xl bg-white px-4 py-3 text-slate-800 shadow-xl sm:block">
                    <p class="text-xs text-slate-500">Event aktif</p>
                    <p class="text-lg font-bold text-emerald-700">{{ $stats['events'] }} kegiatan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="relative z-10 mx-auto -mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-4 rounded-3xl border border-slate-200/80 bg-white p-5 shadow-xl shadow-emerald-950/5 sm:p-6 lg:grid-cols-4">
            <div class="rounded-2xl bg-emerald-50/70 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700/70">Sampah dikelola</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">{{ number_format($stats['waste_kg'], 1, ',', '.') }} <span class="text-base font-semibold text-slate-500">kg</span></p>
            </div>
            <div class="rounded-2xl bg-lime-50/70 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-lime-700/70">Poin diberikan</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">{{ number_format($stats['points'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-teal-50/70 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-700/70">Anggota aktif</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">{{ number_format($stats['users'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl bg-sky-50/70 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-sky-700/70">Event komunitas</p>
                <p class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">{{ number_format($stats['events'], 0, ',', '.') }}</p>
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-sm font-bold uppercase tracking-wider text-emerald-600">Cara Kerja</span>
            <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Dari sampah menjadi manfaat dalam 4 langkah</h2>
            <p class="mt-4 text-base leading-relaxed text-slate-600">Alur sederhana yang transparan untuk pengguna maupun pengelola bank sampah.</p>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'fa-solid fa-recycle', 'step' => '01', 'title' => 'Setor Sampah', 'desc' => 'Ajukan setoran dengan memilih jenis sampah dan perkiraan berat, lalu bawa sampah ke bank sampah.'],
                ['icon' => 'fa-solid fa-circle-check', 'step' => '02', 'title' => 'Verifikasi & Poin', 'desc' => 'Admin menimbang sampah, menyetujui setoran, dan poin otomatis masuk ke saldo Anda.'],
                ['icon' => 'fa-solid fa-tree', 'step' => '03', 'title' => 'Ikuti Event', 'desc' => 'Daftar kegiatan komunitas seperti penanaman pohon dan dapatkan bonus poin saat hadir.'],
                ['icon' => 'fa-solid fa-couch', 'step' => '04', 'title' => 'Tukar Hadiah', 'desc' => 'Tukarkan poin dengan furnitur dan produk olahan sampah hasil karya komunitas.'],
            ] as $step)
                <div class="group relative rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5">
                    <span class="absolute right-5 top-5 text-xs font-bold tracking-widest text-slate-300">{{ $step['step'] }}</span>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl text-emerald-600 ring-1 ring-inset ring-emerald-600/10"><i class="{{ $step['icon'] }}" aria-hidden="true"></i></div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kategori --}}
    <section id="kategori" class="scroll-mt-24 bg-slate-50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div class="max-w-xl">
                    <span class="text-sm font-bold uppercase tracking-wider text-emerald-600">Kategori Sampah</span>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Jenis sampah yang kami terima</h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-600">Setiap jenis sampah memiliki nilai poin berbeda per satuan berat.</p>
                </div>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($categories as $category)
                    <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-lg text-emerald-600"><i class="{{ $category->icon }}" aria-hidden="true"></i></div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-bold text-slate-900">{{ $category->name }}</h3>
                                <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
                                    {{ number_format($category->points_per_unit, 0, ',', '.') }} poin/{{ $category->unit }}
                                </span>
                            </div>
                            @if ($category->description)
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada kategori sampah.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Hadiah --}}
    <section id="hadiah" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="max-w-xl">
                <span class="text-sm font-bold uppercase tracking-wider text-emerald-600">Katalog Hadiah</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Produk olahan sampah pilihan</h2>
                <p class="mt-3 text-base leading-relaxed text-slate-600">Furnitur dan kerajinan hasil daur ulang yang bisa ditukarkan dengan poin atau dibeli langsung dengan uang.</p>
            </div>
            @auth
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat semua hadiah <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @endauth
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($rewards as $reward)
                <div class="flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg hover:shadow-emerald-900/5">
                    <div class="flex h-36 items-center justify-center bg-gradient-to-br from-emerald-50 via-lime-50 to-teal-50 text-5xl text-emerald-600">
                        <i class="{{ $reward->icon }}" aria-hidden="true"></i>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">{{ $reward->category }}</span>
                        <h3 class="mt-1 font-bold text-slate-900">{{ $reward->name }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $reward->description }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-base font-bold text-emerald-700">{{ number_format($reward->points_cost, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">poin</span></span>
                            <span class="text-xs text-slate-500">Stok {{ $reward->stock }}</span>
                        </div>
                        <p class="mt-1.5 text-sm font-semibold text-amber-700">atau Rp {{ number_format($reward->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada hadiah tersedia.</p>
            @endforelse
        </div>
    </section>

    {{-- Event --}}
    <section id="event" class="scroll-mt-24 bg-gradient-to-b from-slate-50 to-emerald-50/50 py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl">
                <span class="text-sm font-bold uppercase tracking-wider text-emerald-600">Event Komunitas</span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Aksi nyata untuk lingkungan</h2>
                <p class="mt-3 text-base leading-relaxed text-slate-600">Ikuti kegiatan komunitas dan dapatkan poin tambahan setiap kali hadir.</p>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-3">
                @forelse ($upcomingEvents as $event)
                    <div class="flex flex-col rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-xl text-emerald-600"><i class="{{ $event->icon }}" aria-hidden="true"></i></div>
                            <span class="rounded-full bg-lime-100 px-3 py-1 text-xs font-bold text-lime-800">+{{ number_format($event->points_reward, 0, ',', '.') }} poin</span>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $event->title }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>
                        <div class="mt-5 space-y-2 text-sm text-slate-600">
                            <p class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 text-emerald-600" /> {{ $event->starts_at->translatedFormat('l, d F Y · H:i') }}</p>
                            <p class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 text-emerald-600" /> {{ $event->location }}</p>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-500">
                            <span>{{ $event->registeredCount() }} peserta terdaftar</span>
                            <span>{{ $event->quota ? 'Kuota '.$event->quota : 'Kuota terbuka' }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada event mendatang.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700 px-6 py-12 text-center text-white sm:px-12 sm:py-16">
            <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-16 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-2xl">
                <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Siap mengubah sampah Anda menjadi manfaat?</h2>
                <p class="mt-4 text-base leading-relaxed text-emerald-100/85">Bergabunglah dengan komunitas Resiku hari ini. Setor sampah pertama Anda dan mulai kumpulkan poin untuk hadiah daur ulang.</p>
                <div class="mt-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-lime-400/20 hover:bg-lime-300">
                            Buka Dashboard <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-6 py-3 text-sm font-bold text-emerald-950 shadow-lg shadow-lime-400/20 hover:bg-lime-300">
                            Daftar Gratis Sekarang <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

<x-layouts.public>
    {{-- Hero --}}
    <section class="border-b border-hairline bg-butter">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-24 pt-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pb-28 lg:pt-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-forest-deep ring-1 ring-inset ring-hairline">
                    <x-icon name="leaf" class="h-3.5 w-3.5" /> Subtema Lingkungan &amp; Keberlanjutan
                </span>
                <h1 class="mt-6 text-[40px] font-semibold leading-[1.08] tracking-tight text-ink sm:text-[52px] lg:text-[58px]">
                    Ubah sampah jadi poin,<br>
                    poin jadi <span class="text-forest">manfaat.</span>
                </h1>
                <p class="mt-6 max-w-xl text-[15px] leading-relaxed text-muted sm:text-base">
                    Resiku adalah bank sampah digital yang menghubungkan masyarakat, pengelola bank sampah, dan komunitas lingkungan. Setor sampah, dapatkan poin, ikuti aksi penghijauan, lalu tukarkan poin dengan furnitur daur ulang.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">
                            Buka Dashboard
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">
                            Mulai Setor Sampah
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full bg-white px-6 py-3 text-sm font-semibold text-ink ring-1 ring-inset ring-hairline-strong/70 transition hover:bg-muted-pill">
                            Sudah punya akun? Masuk
                        </a>
                    @endauth
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 text-[13.5px] text-muted">
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-forest" /> Poin transparan</span>
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-forest" /> Event komunitas</span>
                    <span class="flex items-center gap-2"><x-icon name="check" class="h-4 w-4 text-forest" /> Produk daur ulang</span>
                </div>
            </div>

            {{-- Illustration card --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="relative rounded-3xl border border-hairline bg-white p-6 shadow-float">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11.5px] font-medium uppercase tracking-[0.12em] text-muted">Saldo Poin Anda</p>
                            <p class="mt-1.5 text-[40px] font-semibold leading-none tracking-tight tabular-nums text-ink">2.450 <span class="text-base font-semibold text-forest">poin</span></p>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-butter text-xl text-forest-deep">
                            <x-icon name="coins" class="h-6 w-6" />
                        </span>
                    </div>

                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-3 rounded-2xl border border-hairline bg-cream p-3.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-butter text-base text-forest-deep">
                                <x-icon name="recycle" class="h-5 w-5" />
                            </span>
                            <div class="flex-1">
                                <p class="text-[13.5px] font-semibold text-ink">Setor Botol Plastik · 4,5 kg</p>
                                <p class="text-xs text-muted">Disetujui admin · hari ini</p>
                            </div>
                            <span class="text-[13.5px] font-semibold tabular-nums text-forest-deep">+2.250</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-hairline bg-cream p-3.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-butter text-base text-forest-deep">
                                <x-icon name="tree" class="h-5 w-5" />
                            </span>
                            <div class="flex-1">
                                <p class="text-[13.5px] font-semibold text-ink">Event Tanam 200 Pohon</p>
                                <p class="text-xs text-muted">Kehadiran tercatat</p>
                            </div>
                            <span class="text-[13.5px] font-semibold tabular-nums text-forest-deep">+300</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-hairline bg-cream p-3.5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-butter text-base text-forest-deep">
                                <x-icon name="chair" class="h-5 w-5" />
                            </span>
                            <div class="flex-1">
                                <p class="text-[13.5px] font-semibold text-ink">Tukar Kursi Anyaman Ban Bekas</p>
                                <p class="text-xs text-muted">Menunggu diproses</p>
                            </div>
                            <span class="text-[13.5px] font-semibold tabular-nums text-rose-700">−2.500</span>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl bg-muted-pill p-4">
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>Target hadiah berikutnya</span>
                            <span class="font-semibold tabular-nums text-forest-deep">2.450 / 3.200</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white">
                            <div class="h-full w-[76%] rounded-full bg-forest"></div>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-5 -left-4 hidden rotate-[-4deg] rounded-2xl border border-hairline bg-white px-4 py-3 text-ink shadow-float sm:block">
                    <p class="text-xs text-muted">Sampah terserap</p>
                    <p class="text-[17px] font-semibold tabular-nums text-forest-deep">{{ number_format($stats['waste_kg'], 1, ',', '.') }} kg</p>
                </div>
                <div class="absolute -bottom-5 -right-3 hidden rotate-[4deg] rounded-2xl border border-hairline bg-white px-4 py-3 text-ink shadow-float sm:block">
                    <p class="text-xs text-muted">Event aktif</p>
                    <p class="text-[17px] font-semibold tabular-nums text-forest-deep">{{ $stats['events'] }} kegiatan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="relative z-10 mx-auto -mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 gap-3 rounded-3xl border border-hairline bg-white p-3 shadow-soft sm:p-4 lg:grid-cols-4">
            <div class="flex items-start justify-between gap-3 rounded-2xl bg-muted-pill p-5">
                <div>
                    <p class="text-[11.5px] font-semibold uppercase tracking-[0.1em] text-muted">Sampah dikelola</p>
                    <p class="mt-2.5 text-[26px] font-medium leading-none tracking-tight tabular-nums text-ink sm:text-[30px]">{{ number_format($stats['waste_kg'], 1, ',', '.') }} <span class="text-sm font-medium text-muted">kg</span></p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><x-icon name="recycle" class="h-4 w-4" /></span>
            </div>
            <div class="flex items-start justify-between gap-3 rounded-2xl bg-muted-pill p-5">
                <div>
                    <p class="text-[11.5px] font-semibold uppercase tracking-[0.1em] text-muted">Poin diberikan</p>
                    <p class="mt-2.5 text-[26px] font-medium leading-none tracking-tight tabular-nums text-ink sm:text-[30px]">{{ number_format($stats['points'], 0, ',', '.') }}</p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><x-icon name="coins" class="h-4 w-4" /></span>
            </div>
            <div class="flex items-start justify-between gap-3 rounded-2xl bg-muted-pill p-5">
                <div>
                    <p class="text-[11.5px] font-semibold uppercase tracking-[0.1em] text-muted">Anggota aktif</p>
                    <p class="mt-2.5 text-[26px] font-medium leading-none tracking-tight tabular-nums text-ink sm:text-[30px]">{{ number_format($stats['users'], 0, ',', '.') }}</p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><x-icon name="users" class="h-4 w-4" /></span>
            </div>
            <div class="flex items-start justify-between gap-3 rounded-2xl bg-muted-pill p-5">
                <div>
                    <p class="text-[11.5px] font-semibold uppercase tracking-[0.1em] text-muted">Event komunitas</p>
                    <p class="mt-2.5 text-[26px] font-medium leading-none tracking-tight tabular-nums text-ink sm:text-[30px]">{{ number_format($stats['events'], 0, ',', '.') }}</p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><x-icon name="calendar" class="h-4 w-4" /></span>
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-forest">Cara Kerja</span>
            <h2 class="mt-3 text-[28px] font-semibold tracking-tight text-ink sm:text-[36px]">Dari sampah menjadi manfaat dalam 4 langkah</h2>
            <p class="mt-4 text-[15px] leading-relaxed text-muted">Alur sederhana yang transparan untuk pengguna maupun pengelola bank sampah.</p>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'fa-solid fa-recycle', 'step' => '01', 'title' => 'Setor Sampah', 'desc' => 'Ajukan setoran dengan memilih jenis sampah dan perkiraan berat, lalu bawa sampah ke bank sampah.'],
                ['icon' => 'fa-solid fa-circle-check', 'step' => '02', 'title' => 'Verifikasi & Poin', 'desc' => 'Admin menimbang sampah, menyetujui setoran, dan poin otomatis masuk ke saldo Anda.'],
                ['icon' => 'fa-solid fa-tree', 'step' => '03', 'title' => 'Ikuti Event', 'desc' => 'Daftar kegiatan komunitas seperti penanaman pohon dan dapatkan bonus poin saat hadir.'],
                ['icon' => 'fa-solid fa-couch', 'step' => '04', 'title' => 'Tukar Hadiah', 'desc' => 'Tukarkan poin dengan furnitur dan produk olahan sampah hasil karya komunitas.'],
            ] as $step)
                <div class="group relative rounded-3xl border border-hairline bg-white p-6 shadow-soft transition hover:-translate-y-1 hover:border-hairline-strong">
                    <span class="absolute right-6 top-6 text-xs font-semibold tracking-[0.18em] text-[#B3AFA2]">{{ $step['step'] }}</span>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-butter text-lg text-forest-deep">
                        <i class="{{ $step['icon'] }}" aria-hidden="true"></i>
                    </div>
                    <h3 class="mt-5 text-[17px] font-semibold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-[13.5px] leading-relaxed text-muted">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Kategori --}}
    <section id="kategori" class="scroll-mt-24 border-y border-hairline bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-forest">Kategori Sampah</span>
                <h2 class="mt-3 text-[28px] font-semibold tracking-tight text-ink sm:text-[36px]">Jenis sampah yang kami terima</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-muted">Setiap jenis sampah memiliki nilai poin berbeda per satuan berat.</p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($categories as $category)
                    <div class="flex items-start gap-4 rounded-2xl border border-hairline bg-cream p-5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-butter text-base text-forest-deep">
                            <i class="{{ $category->icon }}" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-[15px] font-semibold text-ink">{{ $category->name }}</h3>
                                <span class="shrink-0 rounded-full bg-white px-2.5 py-1 text-[11.5px] font-semibold tabular-nums text-forest-deep ring-1 ring-inset ring-hairline-strong/60">
                                    {{ number_format($category->points_per_unit, 0, ',', '.') }} poin/{{ $category->unit }}
                                </span>
                            </div>
                            @if ($category->description)
                                <p class="mt-1.5 text-[13px] leading-relaxed text-muted">{{ $category->description }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted">Belum ada kategori sampah.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Hadiah --}}
    <section id="hadiah" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-20 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div class="max-w-xl">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-forest">Katalog Hadiah</span>
                <h2 class="mt-3 text-[28px] font-semibold tracking-tight text-ink sm:text-[36px]">Produk olahan sampah pilihan</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-muted">Furnitur dan kerajinan hasil daur ulang yang bisa ditukarkan dengan poin atau dibeli langsung dengan uang.</p>
            </div>
            @auth
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:text-forest-deep">
                    Lihat semua hadiah <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @endauth
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($rewards as $reward)
                <div class="flex flex-col overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft transition hover:-translate-y-1 hover:shadow-float">
                    <div class="flex h-36 items-center justify-center bg-muted-pill">
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-butter text-2xl text-forest-deep">
                            <i class="{{ $reward->icon }}" aria-hidden="true"></i>
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">{{ $reward->category }}</span>
                        <h3 class="mt-1.5 text-[15px] font-semibold text-ink">{{ $reward->name }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-[13px] leading-relaxed text-muted">{{ $reward->description }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-base font-semibold tabular-nums text-forest">{{ number_format($reward->points_cost, 0, ',', '.') }} <span class="text-xs font-medium text-muted">poin</span></span>
                            <span class="text-xs text-muted">Stok {{ $reward->stock }}</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-semibold tabular-nums text-ink">atau Rp {{ number_format($reward->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-muted">Belum ada hadiah tersedia.</p>
            @endforelse
        </div>
    </section>

    {{-- Event --}}
    <section id="event" class="scroll-mt-24 border-y border-hairline bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-xl">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-forest">Event Komunitas</span>
                <h2 class="mt-3 text-[28px] font-semibold tracking-tight text-ink sm:text-[36px]">Aksi nyata untuk lingkungan</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-muted">Ikuti kegiatan komunitas dan dapatkan poin tambahan setiap kali hadir.</p>
            </div>

            <div class="mt-10 grid gap-5 lg:grid-cols-3">
                @forelse ($upcomingEvents as $event)
                    <div class="flex flex-col rounded-3xl border border-hairline bg-cream p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-butter text-lg text-forest-deep">
                                <i class="{{ $event->icon }}" aria-hidden="true"></i>
                            </div>
                            <span class="rounded-full bg-butter px-3 py-1 text-xs font-semibold tabular-nums text-[#5B4A15]">+{{ number_format($event->points_reward, 0, ',', '.') }} poin</span>
                        </div>
                        <h3 class="mt-4 text-[17px] font-semibold text-ink">{{ $event->title }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-[13.5px] leading-relaxed text-muted">{{ $event->description }}</p>
                        <div class="mt-5 space-y-2 text-[13px] text-muted">
                            <p class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 text-forest" /> {{ $event->starts_at->translatedFormat('l, d F Y · H:i') }}</p>
                            <p class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 text-forest" /> {{ $event->location }}</p>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-hairline pt-4 text-xs text-muted">
                            <span>{{ $event->registeredCount() }} peserta terdaftar</span>
                            <span>{{ $event->quota ? 'Kuota '.$event->quota : 'Kuota terbuka' }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted">Belum ada event mendatang.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-forest px-6 py-14 text-center text-white sm:px-12 sm:py-16">
            <div class="mx-auto max-w-2xl">
                <h2 class="text-[28px] font-semibold tracking-tight sm:text-[36px]">Siap mengubah sampah Anda menjadi manfaat?</h2>
                <p class="mt-4 text-[15px] leading-relaxed text-white/80">Bergabunglah dengan komunitas Resiku hari ini. Setor sampah pertama Anda dan mulai kumpulkan poin untuk hadiah daur ulang.</p>
                <div class="mt-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-full bg-butter px-6 py-3 text-sm font-semibold text-forest-deep shadow-sm transition hover:bg-white">
                            Buka Dashboard <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-full bg-butter px-6 py-3 text-sm font-semibold text-forest-deep shadow-sm transition hover:bg-white">
                            Daftar Gratis Sekarang <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

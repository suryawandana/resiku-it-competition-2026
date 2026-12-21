<x-layouts.dashboard title="Beranda">
    <div class="space-y-6">
        {{-- Greeting hero --}}
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700 p-6 text-white shadow-lg shadow-emerald-900/10 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <p class="text-sm font-medium text-emerald-200/80">Selamat datang kembali,</p>
                    <h2 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Halo, {{ $user->name }} <i class="fa-solid fa-hand text-lime-300" aria-hidden="true"></i></h2>
                    <p class="mt-3 max-w-lg text-sm leading-relaxed text-emerald-100/80">
                        Terus setor sampah dan ikuti event komunitas untuk mengumpulkan poin. Saat ini ada
                        <span class="font-semibold text-lime-300">{{ $affordableRewards }} hadiah</span> yang bisa Anda tukarkan.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('deposits.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-4 py-2.5 text-sm font-bold text-emerald-950 shadow-sm hover:bg-lime-300">
                            <x-icon name="plus" class="h-4 w-4" /> Setor Sampah
                        </a>
                        <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/20 hover:bg-white/15">
                            <x-icon name="gift" class="h-4 w-4" /> Lihat Katalog Hadiah
                        </a>
                    </div>
                </div>
                <div class="shrink-0 rounded-2xl bg-white/10 p-5 ring-1 ring-inset ring-white/15 backdrop-blur sm:min-w-56">
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-200/75">Saldo Poin</p>
                    <p class="mt-1 text-4xl font-bold tracking-tight">{{ number_format($user->points, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-emerald-200/70">poin siap ditukarkan</p>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Total Sampah Disetor" :value="number_format($totalWeight, 1, ',', '.').' kg'" icon="fa-solid fa-recycle" tone="emerald" hint="Dari setoran yang disetujui" />
            <x-stat-card label="Setoran Menunggu" :value="number_format($pendingDeposits, 0, ',', '.')" icon="fa-solid fa-hourglass-half" tone="amber" hint="Menunggu verifikasi admin" />
            <x-stat-card label="Event Terdaftar" :value="number_format($upcomingRegistrations, 0, ',', '.')" icon="fa-solid fa-tree" tone="sky" hint="Event mendatang yang Anda ikuti" />
            <x-stat-card label="Hadiah Terjangkau" :value="number_format($affordableRewards, 0, ',', '.')" icon="fa-solid fa-gift" tone="lime" hint="Sesuai saldo poin saat ini" />
        </section>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                {{-- Upcoming events --}}
                <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Event Komunitas Mendatang</h3>
                            <p class="mt-0.5 text-sm text-slate-500">Daftar dan hadir untuk mendapatkan poin tambahan.</p>
                        </div>
                        <a href="{{ route('events.index') }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($upcomingEvents as $event)
                            @php $myRegistration = $myRegistrations->get($event->id); @endphp
                            <a href="{{ route('events.show', $event) }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 transition hover:border-emerald-200 hover:bg-emerald-50/40">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-2xl"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-semibold text-slate-900">{{ $event->title }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                        <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ $event->starts_at->translatedFormat('d M Y · H:i') }}</span>
                                        <span class="inline-flex items-center gap-1"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $event->location }}</span>
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1.5">
                                    <span class="rounded-full bg-lime-100 px-2.5 py-1 text-xs font-bold text-lime-800">+{{ number_format($event->points_reward, 0, ',', '.') }}</span>
                                    @if ($myRegistration && $myRegistration->status->value === 'registered')
                                        <span class="text-xs font-semibold text-emerald-700">Terdaftar</span>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada event mendatang.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Recent deposits --}}
                <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Setoran Terbaru</h3>
                            <p class="mt-0.5 text-sm text-slate-500">Pantau status verifikasi setoran sampah Anda.</p>
                        </div>
                        <a href="{{ route('deposits.index') }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                    </div>

                    @if ($recentDeposits->isEmpty())
                        <div class="mt-5 rounded-2xl border border-dashed border-slate-300 p-6 text-center">
                            <p class="text-sm text-slate-500">Anda belum pernah mengajukan setoran sampah.</p>
                            <a href="{{ route('deposits.create') }}" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                                <x-icon name="plus" class="h-4 w-4" /> Buat setoran pertama
                            </a>
                        </div>
                    @else
                        <div class="mt-5 divide-y divide-slate-100">
                            @foreach ($recentDeposits as $deposit)
                                <a href="{{ route('deposits.show', $deposit) }}" class="flex items-center gap-4 py-3 first:pt-0 last:pb-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $deposit->wasteCategory->name }}</p>
                                        <p class="text-xs text-slate-500">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }} · {{ $deposit->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-end gap-1">
                                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" />
                                        @if ($deposit->status->value === 'approved')
                                            <span class="text-xs font-bold text-emerald-700">+{{ number_format($deposit->points_awarded, 0, ',', '.') }} poin</span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <div class="space-y-6">
                {{-- Point history --}}
                <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-base font-bold text-slate-900">Mutasi Poin Terbaru</h3>
                        <a href="{{ route('points.index') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse ($recentTransactions as $transaction)
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-base"><i class="{{ $transaction->type->icon() }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $transaction->description }}</p>
                                    <p class="text-xs text-slate-500">{{ $transaction->created_at->translatedFormat('d M Y · H:i') }}</p>
                                </div>
                                <span class="shrink-0 text-sm font-bold {{ $transaction->amount > 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                                    {{ $transaction->amount > 0 ? '+' : '−' }}{{ number_format(abs($transaction->amount), 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada transaksi poin.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Leaderboard --}}
                <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center gap-2">
                        <span class="text-amber-500"><x-icon name="trophy" class="h-5 w-5" /></span>
                        <h3 class="text-base font-bold text-slate-900">Papan Peringkat</h3>
                    </div>
                    <p class="mt-0.5 text-sm text-slate-500">Pengguna dengan poin terbanyak.</p>

                    <ol class="mt-4 space-y-2.5">
                        @foreach ($leaderboard as $index => $member)
                            <li class="flex items-center gap-3 rounded-xl px-2.5 py-2 {{ $member->id === $user->id ? 'bg-emerald-50 ring-1 ring-inset ring-emerald-600/10' : '' }}">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $index < 3 ? 'bg-lime-100 text-lime-800' : 'bg-slate-100 text-slate-600' }}">{{ $index + 1 }}</span>
                                <span class="min-w-0 flex-1 truncate text-sm font-medium text-slate-800">{{ $member->name }}{{ $member->id === $user->id ? ' (Anda)' : '' }}</span>
                                <span class="shrink-0 text-sm font-bold text-emerald-700">{{ number_format($member->points, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>
        </div>
    </div>
</x-layouts.dashboard>

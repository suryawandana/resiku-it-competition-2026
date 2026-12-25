<x-layouts.dashboard title="Beranda">
    <div class="space-y-6">
        {{-- Greeting hero --}}
        <section class="rounded-3xl border border-hairline bg-butter p-6 sm:p-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <p class="text-[13px] font-medium text-muted">Selamat datang kembali,</p>
                    <h2 class="mt-1.5 text-[26px] font-semibold tracking-tight text-ink sm:text-[32px]">Halo, {{ $user->name }} <i class="fa-solid fa-hand text-forest" aria-hidden="true"></i></h2>
                    <p class="mt-3 max-w-lg text-[13.5px] leading-relaxed text-muted">
                        Terus setor sampah dan ikuti event komunitas untuk mengumpulkan poin. Saat ini ada
                        <span class="font-semibold text-forest-deep">{{ $affordableRewards }} hadiah</span> yang bisa Anda tukarkan.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('deposits.create') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-[13.5px] font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">
                            <x-icon name="plus" class="h-4 w-4" /> Setor Sampah
                        </a>
                        <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-[13.5px] font-semibold text-ink ring-1 ring-inset ring-hairline-strong/70 transition hover:bg-muted-pill">
                            <x-icon name="gift" class="h-4 w-4" /> Lihat Katalog Hadiah
                        </a>
                    </div>
                </div>
                <div class="shrink-0 rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:min-w-56">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-muted">Saldo Poin</p>
                    <p class="mt-2 text-[36px] font-medium leading-none tracking-tight tabular-nums text-ink">{{ number_format($user->points, 0, ',', '.') }}</p>
                    <p class="mt-2 text-xs text-muted">poin siap ditukarkan</p>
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
                <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-[16px] font-semibold text-ink">Event Komunitas Mendatang</h3>
                            <p class="mt-0.5 text-[13px] text-muted">Daftar dan hadir untuk mendapatkan poin tambahan.</p>
                        </div>
                        <a href="{{ route('events.index') }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($upcomingEvents as $event)
                            @php $myRegistration = $myRegistrations->get($event->id); @endphp
                            <a href="{{ route('events.show', $event) }}" class="flex items-center gap-4 rounded-2xl border border-hairline bg-cream p-4 transition hover:border-hairline-strong hover:bg-muted-pill">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-butter text-base text-forest-deep"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $event->title }}</p>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                        <span class="inline-flex items-center gap-1"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ $event->starts_at->translatedFormat('d M Y · H:i') }}</span>
                                        <span class="inline-flex items-center gap-1"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $event->location }}</span>
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-1.5">
                                    <span class="rounded-full bg-butter px-2.5 py-1 text-xs font-semibold tabular-nums text-[#5B4A15]">+{{ number_format($event->points_reward, 0, ',', '.') }}</span>
                                    @if ($myRegistration && $myRegistration->status->value === 'registered')
                                        <span class="text-[11.5px] font-semibold text-forest">Terdaftar</span>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <p class="rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Belum ada event mendatang.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Recent deposits --}}
                <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-[16px] font-semibold text-ink">Setoran Terbaru</h3>
                            <p class="mt-0.5 text-[13px] text-muted">Pantau status verifikasi setoran sampah Anda.</p>
                        </div>
                        <a href="{{ route('deposits.index') }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                    </div>

                    @if ($recentDeposits->isEmpty())
                        <div class="mt-5 rounded-2xl border border-dashed border-hairline-strong p-6 text-center">
                            <p class="text-[13px] text-muted">Anda belum pernah mengajukan setoran sampah.</p>
                            <a href="{{ route('deposits.create') }}" class="mt-3 inline-flex items-center gap-1.5 text-[13px] font-semibold text-forest hover:text-forest-deep">
                                <x-icon name="plus" class="h-4 w-4" /> Buat setoran pertama
                            </a>
                        </div>
                    @else
                        <div class="mt-5 divide-y divide-hairline">
                            @foreach ($recentDeposits as $deposit)
                                <a href="{{ route('deposits.show', $deposit) }}" class="flex items-center gap-4 py-3.5 first:pt-0 last:pb-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-ink">{{ $deposit->wasteCategory->name }}</p>
                                        <p class="text-xs text-muted">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }} · {{ $deposit->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-end gap-1">
                                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" />
                                        @if ($deposit->status->value === 'approved')
                                            <span class="text-xs font-semibold tabular-nums text-forest">+{{ number_format($deposit->points_awarded, 0, ',', '.') }} poin</span>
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
                <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-[16px] font-semibold text-ink">Mutasi Poin Terbaru</h3>
                        <a href="{{ route('points.index') }}" class="text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        @forelse ($recentTransactions as $transaction)
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-muted-pill text-sm text-forest-deep"><i class="{{ $transaction->type->icon() }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[13px] font-medium text-ink">{{ $transaction->description }}</p>
                                    <p class="text-xs text-muted">{{ $transaction->created_at->translatedFormat('d M Y · H:i') }}</p>
                                </div>
                                <span class="shrink-0 text-[13px] font-semibold tabular-nums {{ $transaction->amount > 0 ? 'text-forest' : 'text-rose-700' }}">
                                    {{ $transaction->amount > 0 ? '+' : '−' }}{{ number_format(abs($transaction->amount), 0, ',', '.') }}
                                </span>
                            </div>
                        @empty
                            <p class="text-[13px] text-muted">Belum ada transaksi poin.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Leaderboard --}}
                <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><x-icon name="trophy" class="h-4 w-4" /></span>
                        <h3 class="text-[16px] font-semibold text-ink">Papan Peringkat</h3>
                    </div>
                    <p class="mt-1.5 text-[13px] text-muted">Pengguna dengan poin terbanyak.</p>

                    <ol class="mt-4 space-y-2">
                        @foreach ($leaderboard as $index => $member)
                            <li class="flex items-center gap-3 rounded-xl px-3 py-2 {{ $member->id === $user->id ? 'bg-butter' : '' }}">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $index < 3 ? 'bg-butter text-forest-deep' : 'bg-muted-pill text-muted' }}">{{ $index + 1 }}</span>
                                <span class="min-w-0 flex-1 truncate text-[13px] font-medium text-ink">{{ $member->name }}{{ $member->id === $user->id ? ' (Anda)' : '' }}</span>
                                <span class="shrink-0 text-[13px] font-semibold tabular-nums text-forest-deep">{{ number_format($member->points, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>
        </div>
    </div>
</x-layouts.dashboard>

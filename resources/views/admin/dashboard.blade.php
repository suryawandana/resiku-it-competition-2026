<x-layouts.dashboard title="Dashboard Admin">
    <div class="space-y-6">
        <section class="rounded-3xl border border-hairline bg-butter p-6 sm:p-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                <div>
                    <p class="text-[13px] font-medium text-muted">Panel Administrator Resiku</p>
                    <h2 class="mt-1.5 text-[26px] font-semibold tracking-tight text-ink sm:text-[32px]">Halo, {{ auth()->user()->name }} <i class="fa-solid fa-hand text-forest" aria-hidden="true"></i></h2>
                    <p class="mt-3 max-w-2xl text-[13.5px] leading-relaxed text-muted">
                        Ada <span class="font-semibold text-forest-deep">{{ $stats['pending_deposits'] }} setoran sampah</span>,
                        <span class="font-semibold text-forest-deep">{{ $stats['pending_redemptions'] }} penukaran hadiah</span>, dan
                        <span class="font-semibold text-forest-deep">{{ $stats['pending_purchases'] }} pembelian produk</span> yang menunggu diproses. Kelola kategori, hadiah, dan event komunitas dari menu samping.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('admin.deposits.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-[13.5px] font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep">
                            <x-icon name="recycle" class="h-4 w-4" /> Verifikasi Setoran
                        </a>
                        <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-[13.5px] font-semibold text-ink ring-1 ring-inset ring-hairline-strong/70 transition hover:bg-muted-pill">
                            <x-icon name="plus" class="h-4 w-4" /> Buat Event Baru
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Setoran Menunggu" :value="number_format($stats['pending_deposits'], 0, ',', '.')" icon="fa-solid fa-hourglass-half" tone="amber" hint="Perlu diverifikasi" />
            <x-stat-card label="Penukaran Menunggu" :value="number_format($stats['pending_redemptions'], 0, ',', '.')" icon="fa-solid fa-box-open" tone="sky" hint="Perlu diproses" />
            <x-stat-card label="Pembelian Menunggu" :value="number_format($stats['pending_purchases'], 0, ',', '.')" icon="fa-solid fa-cart-shopping" tone="lime" hint="Menunggu konfirmasi pembayaran" />
            <x-stat-card label="Sampah Dikelola" :value="number_format($stats['waste_kg'], 1, ',', '.').' kg'" icon="fa-solid fa-recycle" tone="emerald" hint="Total setoran disetujui" />
        </section>

        <section class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Anggota Terdaftar" :value="number_format($stats['users'], 0, ',', '.')" icon="fa-solid fa-users" tone="lime" hint="Pengguna aktif terdaftar" />
            <x-stat-card label="Total Poin Diberikan" :value="number_format($stats['points_distributed'], 0, ',', '.')" icon="fa-solid fa-coins" tone="violet" hint="Dari setoran, event, dan pengembalian" />
            <x-stat-card label="Event Aktif Mendatang" :value="number_format($stats['active_events'], 0, ',', '.')" icon="fa-solid fa-tree" tone="emerald" hint="Masih membuka pendaftaran" />
        </section>

        <div class="grid gap-6 lg:grid-cols-2 xl:grid-cols-3">
            {{-- Pending deposits --}}
            <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-[16px] font-semibold text-ink">Setoran Menunggu Verifikasi</h3>
                        <p class="mt-0.5 text-[13px] text-muted">Setoran terbaru dari pengguna.</p>
                    </div>
                    <a href="{{ route('admin.deposits.index', ['status' => 'pending']) }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                </div>

                @if ($latestPendingDeposits->isEmpty())
                    <p class="mt-5 rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Tidak ada setoran yang menunggu verifikasi.</p>
                @else
                    <div class="mt-4 divide-y divide-hairline">
                        @foreach ($latestPendingDeposits as $deposit)
                            <div class="flex items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $deposit->user->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $deposit->wasteCategory->name }} · {{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }} · {{ $deposit->created_at->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('admin.deposits.show', $deposit) }}" class="shrink-0 rounded-full bg-muted-pill px-3.5 py-1.5 text-xs font-semibold text-forest-deep transition hover:bg-butter">
                                    Proses
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Pending redemptions --}}
            <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-[16px] font-semibold text-ink">Penukaran Menunggu Diproses</h3>
                        <p class="mt-0.5 text-[13px] text-muted">Permintaan penukaran hadiah oleh pengguna.</p>
                    </div>
                    <a href="{{ route('admin.redemptions.index', ['status' => 'pending']) }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                </div>

                @if ($latestPendingRedemptions->isEmpty())
                    <p class="mt-5 rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Tidak ada penukaran yang menunggu diproses.</p>
                @else
                    <div class="mt-4 divide-y divide-hairline">
                        @foreach ($latestPendingRedemptions as $redemption)
                            <div class="flex items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><i class="{{ $redemption->reward->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $redemption->user->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $redemption->quantity }}x {{ $redemption->reward->name }} · {{ number_format($redemption->total_points, 0, ',', '.') }} poin</p>
                                </div>
                                <a href="{{ route('admin.redemptions.index', ['status' => 'pending']) }}" class="shrink-0 rounded-full bg-muted-pill px-3.5 py-1.5 text-xs font-semibold text-forest-deep transition hover:bg-butter">
                                    Proses
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Pending purchases --}}
            <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-[16px] font-semibold text-ink">Pembelian Menunggu Konfirmasi</h3>
                        <p class="mt-0.5 text-[13px] text-muted">Pesanan produk yang dibayar dengan uang.</p>
                    </div>
                    <a href="{{ route('admin.purchases.index', ['status' => 'pending']) }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                </div>

                @if ($latestPendingPurchases->isEmpty())
                    <p class="mt-5 rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Tidak ada pembelian yang menunggu konfirmasi.</p>
                @else
                    <div class="mt-4 divide-y divide-hairline">
                        @foreach ($latestPendingPurchases as $purchase)
                            <div class="flex items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $purchase->user->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $purchase->quantity }}x {{ $purchase->reward->name }} · Rp {{ number_format($purchase->total_price, 0, ',', '.') }} · {{ $purchase->payment_method->label() }}</p>
                                </div>
                                <a href="{{ route('admin.purchases.index', ['status' => 'pending']) }}" class="shrink-0 rounded-full bg-muted-pill px-3.5 py-1.5 text-xs font-semibold text-forest-deep transition hover:bg-butter">
                                    Proses
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Category breakdown --}}
            <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <h3 class="text-[16px] font-semibold text-ink">Sampah Terkumpul per Kategori</h3>
                <p class="mt-0.5 text-[13px] text-muted">Berdasarkan setoran yang telah disetujui.</p>

                @if ($categoryBreakdown->isEmpty())
                    <p class="mt-5 rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Belum ada data kategori.</p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($categoryBreakdown as $category)
                            @php $weight = (float) ($category->approved_weight ?? 0); @endphp
                            <div>
                                <div class="flex items-center justify-between gap-3 text-[13px]">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-butter text-xs text-forest-deep"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                                        <span class="truncate font-medium text-ink">{{ $category->name }}</span>
                                    </span>
                                    <span class="shrink-0 font-semibold tabular-nums text-ink">{{ number_format($weight, 1, ',', '.') }} kg</span>
                                </div>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-muted-pill">
                                    <div class="h-full rounded-full bg-forest" style="width: {{ max(4, ($weight / $maxCategoryWeight) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Upcoming events --}}
            <section class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-[16px] font-semibold text-ink">Event Mendatang</h3>
                        <p class="mt-0.5 text-[13px] text-muted">Pantau pendaftaran peserta event komunitas.</p>
                    </div>
                    <a href="{{ route('admin.events.index') }}" class="shrink-0 text-[13px] font-semibold text-forest hover:text-forest-deep">Semua</a>
                </div>

                @if ($upcomingEvents->isEmpty())
                    <p class="mt-5 rounded-xl bg-muted-pill p-4 text-[13px] text-muted">Belum ada event mendatang.</p>
                @else
                    <div class="mt-4 divide-y divide-hairline">
                        @foreach ($upcomingEvents as $event)
                            <a href="{{ route('admin.events.show', $event) }}" class="flex items-center gap-3 py-3.5 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-sm text-forest-deep"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-ink">{{ $event->title }}</p>
                                    <p class="truncate text-xs text-muted">{{ $event->starts_at->translatedFormat('d M Y · H:i') }} · {{ $event->location }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-muted-pill px-2.5 py-1 text-xs font-semibold tabular-nums text-ink">
                                    {{ $event->registeredCount() }}{{ $event->quota ? '/'.$event->quota : '' }} peserta
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.dashboard>

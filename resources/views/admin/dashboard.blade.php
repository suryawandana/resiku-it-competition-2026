<x-layouts.dashboard title="Dashboard Admin">
    <div class="space-y-6">
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700 p-6 text-white shadow-lg shadow-emerald-900/10 sm:p-8">
            <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-lime-400/20 blur-3xl"></div>
            <div class="relative">
                <p class="text-sm font-medium text-emerald-200/80">Panel Administrator Resiku</p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Halo, {{ auth()->user()->name }} <i class="fa-solid fa-hand text-lime-300" aria-hidden="true"></i></h2>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-emerald-100/80">
                    Ada <span class="font-semibold text-lime-300">{{ $stats['pending_deposits'] }} setoran sampah</span>,
                    <span class="font-semibold text-lime-300">{{ $stats['pending_redemptions'] }} penukaran hadiah</span>, dan
                    <span class="font-semibold text-lime-300">{{ $stats['pending_purchases'] }} pembelian produk</span> yang menunggu diproses. Kelola kategori, hadiah, dan event komunitas dari menu samping.
                </p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('admin.deposits.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-2 rounded-xl bg-lime-400 px-4 py-2.5 text-sm font-bold text-emerald-950 shadow-sm hover:bg-lime-300">
                        <x-icon name="recycle" class="h-4 w-4" /> Verifikasi Setoran
                    </a>
                    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-inset ring-white/20 hover:bg-white/15">
                        <x-icon name="plus" class="h-4 w-4" /> Buat Event Baru
                    </a>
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
            <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Setoran Menunggu Verifikasi</h3>
                        <p class="mt-0.5 text-sm text-slate-500">Setoran terbaru dari pengguna.</p>
                    </div>
                    <a href="{{ route('admin.deposits.index', ['status' => 'pending']) }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                </div>

                @if ($latestPendingDeposits->isEmpty())
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Tidak ada setoran yang menunggu verifikasi.</p>
                @else
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($latestPendingDeposits as $deposit)
                            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $deposit->user->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $deposit->wasteCategory->name }} · {{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }} · {{ $deposit->created_at->diffForHumans() }}</p>
                                </div>
                                <a href="{{ route('admin.deposits.show', $deposit) }}" class="shrink-0 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                                    Proses
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Pending redemptions --}}
            <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Penukaran Menunggu Diproses</h3>
                        <p class="mt-0.5 text-sm text-slate-500">Permintaan penukaran hadiah oleh pengguna.</p>
                    </div>
                    <a href="{{ route('admin.redemptions.index', ['status' => 'pending']) }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                </div>

                @if ($latestPendingRedemptions->isEmpty())
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Tidak ada penukaran yang menunggu diproses.</p>
                @else
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($latestPendingRedemptions as $redemption)
                            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl"><i class="{{ $redemption->reward->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $redemption->user->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $redemption->quantity }}x {{ $redemption->reward->name }} · {{ number_format($redemption->total_points, 0, ',', '.') }} poin</p>
                                </div>
                                <a href="{{ route('admin.redemptions.index', ['status' => 'pending']) }}" class="shrink-0 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                                    Proses
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Pending purchases --}}
            <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pembelian Menunggu Konfirmasi</h3>
                        <p class="mt-0.5 text-sm text-slate-500">Pesanan produk yang dibayar dengan uang.</p>
                    </div>
                    <a href="{{ route('admin.purchases.index', ['status' => 'pending']) }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                </div>

                @if ($latestPendingPurchases->isEmpty())
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Tidak ada pembelian yang menunggu konfirmasi.</p>
                @else
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($latestPendingPurchases as $purchase)
                            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $purchase->user->name }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $purchase->quantity }}x {{ $purchase->reward->name }} · Rp {{ number_format($purchase->total_price, 0, ',', '.') }} · {{ $purchase->payment_method->label() }}</p>
                                </div>
                                <a href="{{ route('admin.purchases.index', ['status' => 'pending']) }}" class="shrink-0 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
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
            <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="text-base font-bold text-slate-900">Sampah Terkumpul per Kategori</h3>
                <p class="mt-0.5 text-sm text-slate-500">Berdasarkan setoran yang telah disetujui.</p>

                @if ($categoryBreakdown->isEmpty())
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada data kategori.</p>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($categoryBreakdown as $category)
                            @php $weight = (float) ($category->approved_weight ?? 0); @endphp
                            <div>
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <span class="w-4 text-center text-emerald-600"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                                        <span class="truncate font-medium text-slate-800">{{ $category->name }}</span>
                                    </span>
                                    <span class="shrink-0 font-semibold text-slate-700">{{ number_format($weight, 1, ',', '.') }} kg</span>
                                </div>
                                <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-lime-400" style="width: {{ max(4, ($weight / $maxCategoryWeight) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Upcoming events --}}
            <section class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Event Mendatang</h3>
                        <p class="mt-0.5 text-sm text-slate-500">Pantau pendaftaran peserta event komunitas.</p>
                    </div>
                    <a href="{{ route('admin.events.index') }}" class="shrink-0 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Semua</a>
                </div>

                @if ($upcomingEvents->isEmpty())
                    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada event mendatang.</p>
                @else
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach ($upcomingEvents as $event)
                            <a href="{{ route('admin.events.show', $event) }}" class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $event->title }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $event->starts_at->translatedFormat('d M Y · H:i') }} · {{ $event->location }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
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

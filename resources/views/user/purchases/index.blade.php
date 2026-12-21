<x-layouts.dashboard title="Pembelian Saya">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Riwayat Pembelian Produk</h2>
                <p class="mt-1 text-sm text-slate-500">Pesanan produk olahan sampah yang Anda beli dengan uang, beserta status pembayarannya.</p>
            </div>
            <a href="{{ route('rewards.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                <x-icon name="cart" class="h-4 w-4" /> Belanja Produk Lain
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Belanja Terkonfirmasi" :value="'Rp '.number_format($totalSpent, 0, ',', '.')" icon="fa-solid fa-money-bill-wave" tone="emerald" />
            <x-stat-card label="Menunggu Pembayaran" :value="number_format($pendingCount, 0, ',', '.')" icon="fa-solid fa-hourglass-half" tone="amber" />
            <x-stat-card label="Total Pesanan" :value="number_format($purchases->total(), 0, ',', '.')" icon="fa-solid fa-receipt" tone="sky" />
        </div>

        @if ($purchases->isEmpty())
            <x-empty-state icon="fa-solid fa-cart-shopping" title="Belum ada pembelian produk" description="Pilih produk olahan sampah di katalog, lalu beli dengan uang melalui transfer bank, QRIS, atau bayar di tempat.">
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    <x-icon name="cart" class="h-4 w-4" /> Lihat Katalog Produk
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Produk</th>
                                <th class="px-4 py-3.5">Total &amp; Metode</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($purchases as $purchase)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $purchase->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">{{ $purchase->reward->name }}</p>
                                                <p class="text-xs text-slate-500"><span class="font-mono">{{ $purchase->code() }}</span> · {{ $purchase->quantity }}x @ Rp {{ number_format($purchase->reward->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-slate-800">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                                        <p class="mt-0.5 inline-flex items-center gap-1.5 text-xs text-slate-500">
                                            <i class="{{ $purchase->payment_method->icon() }} text-slate-400" aria-hidden="true"></i>
                                            {{ $purchase->payment_method->label() }}
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$purchase->status->label()" :classes="$purchase->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('purchases.show', $purchase) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-semibold {{ $purchase->status->value === 'pending' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                            <x-icon name="eye" class="h-4 w-4" /> {{ $purchase->status->value === 'pending' ? 'Bayar' : 'Detail' }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$purchases" />
        @endif
    </div>
</x-layouts.dashboard>

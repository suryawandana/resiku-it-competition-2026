<x-layouts.dashboard title="Pembelian Saya">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Riwayat Pembelian Produk</h2>
                <p class="mt-1 text-sm text-muted">Pesanan produk olahan sampah yang Anda beli dengan uang, beserta status pembayarannya.</p>
            </div>
            <a href="{{ route('rewards.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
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
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-deep">
                    <x-icon name="cart" class="h-4 w-4" /> Lihat Katalog Produk
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Produk</th>
                                <th class="px-4 py-3.5">Total &amp; Metode</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($purchases as $purchase)
                                <tr class="hover:bg-cream">
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $purchase->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-forest"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $purchase->reward->name }}</p>
                                                <p class="text-xs text-muted"><span class="font-mono">{{ $purchase->code() }}</span> · {{ $purchase->quantity }}x @ Rp {{ number_format($purchase->reward->price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-ink">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                                        <p class="mt-0.5 inline-flex items-center gap-1.5 text-xs text-muted">
                                            <i class="{{ $purchase->payment_method->icon() }} text-[#A9A59A]" aria-hidden="true"></i>
                                            {{ $purchase->payment_method->label() }}
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$purchase->status->label()" :classes="$purchase->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('purchases.show', $purchase) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-semibold {{ $purchase->status->value === 'pending' ? 'bg-butter text-forest hover:bg-butter' : 'text-forest hover:bg-muted-pill' }}">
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

<x-layouts.dashboard title="Pembelian Produk">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Pembelian Produk dengan Uang</h2>
            <p class="mt-1 text-sm text-muted">Verifikasi pembayaran pesanan produk olahan sampah. Konfirmasi pembayaran akan mengurangi stok produk.</p>
        </div>

        @php
            $tabs = [
                'all' => ['label' => 'Semua', 'count' => $counts['all']],
                'pending' => ['label' => 'Menunggu Pembayaran', 'count' => $counts['pending']],
                'paid' => ['label' => 'Terkonfirmasi', 'count' => $counts['paid']],
                'rejected' => ['label' => 'Ditolak', 'count' => $counts['rejected']],
            ];
        @endphp

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $key => $tab)
                <a href="{{ route('admin.purchases.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-forest text-white shadow-soft' : 'border border-hairline bg-white text-muted hover:bg-muted-pill' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-white/20 text-white' : 'bg-muted-pill text-muted' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($errors->any())
            <x-form-errors />
        @endif

        @if ($purchases->isEmpty())
            <x-empty-state icon="fa-solid fa-cart-shopping" title="Belum ada pembelian pada filter ini" description="Pesanan produk yang dibeli pengguna dengan uang akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-3 py-3.5">Produk &amp; Pembeli</th>
                                <th class="px-3 py-3.5">Total &amp; Metode</th>
                                <th class="px-3 py-3.5">Status</th>
                                <th class="px-3 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($purchases as $purchase)
                                <tr class="align-top hover:bg-cream">
                                    <td class="px-3 py-4">
                                        <div class="flex items-start gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-forest"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $purchase->reward->name }}</p>
                                                <p class="mt-0.5 text-xs text-muted">{{ $purchase->code() }} · {{ $purchase->quantity }}x · stok {{ $purchase->reward->stock }}</p>
                                                <p class="mt-1 text-xs text-muted"><span class="font-semibold text-ink">{{ $purchase->user->name }}</span> · {{ $purchase->user->email }}</p>
                                                @if ($purchase->notes)
                                                    <p class="mt-0.5 text-xs text-muted">Catatan: {{ $purchase->notes }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        <p class="font-semibold text-ink">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                                        <p class="mt-1 inline-flex items-center gap-1.5 text-xs text-muted">
                                            <i class="{{ $purchase->payment_method->icon() }} text-[#A9A59A]" aria-hidden="true"></i>
                                            {{ $purchase->payment_method->label() }}
                                        </p>
                                    </td>
                                    <td class="px-3 py-4">
                                        <x-status-badge :label="$purchase->status->label()" :classes="$purchase->status->badgeClasses()" />
                                        <p class="mt-1.5 text-xs text-muted">{{ $purchase->created_at->translatedFormat('d M Y · H:i') }}</p>
                                        @if ($purchase->admin_notes)
                                            <p class="mt-1 max-w-[11rem] text-xs text-muted">{{ $purchase->admin_notes }}</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-4 text-right">
                                        @if ($purchase->status->value === 'pending')
                                            <div class="inline-flex w-40 flex-col gap-2 text-left">
                                                <form method="POST" action="{{ route('admin.purchases.approve', $purchase) }}" data-confirm="Konfirmasi pembayaran Rp {{ number_format($purchase->total_price, 0, ',', '.') }} dari {{ $purchase->user->name }}?" data-confirm-title="Konfirmasi Pembayaran" data-confirm-action="Ya, Konfirmasi" data-confirm-tone="primary">
                                                    @csrf
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-forest px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-forest-deep">
                                                        <x-icon name="check-circle" class="h-4 w-4" /> Konfirmasi Bayar
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.purchases.reject', $purchase) }}" data-confirm="Tolak pesanan {{ $purchase->code() }} dari {{ $purchase->user->name }}?" data-confirm-title="Tolak Pesanan" data-confirm-action="Ya, Tolak" data-confirm-tone="danger">
                                                    @csrf
                                                    <input type="text" name="admin_notes" placeholder="Alasan (opsional)"
                                                           class="mb-1.5 w-full rounded-lg border border-hairline-strong bg-white px-2.5 py-1.5 text-xs text-ink outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/20">
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                        <x-icon name="x" class="h-4 w-4" /> Tolak Pesanan
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-muted">{{ $purchase->processed_at?->translatedFormat('d M Y · H:i') }}</span>
                                        @endif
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

<x-layouts.dashboard title="Riwayat Poin">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Riwayat Poin</h2>
            <p class="mt-1 text-sm text-muted">Catatan lengkap setiap poin yang masuk dan keluar dari akun Anda.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Saldo Poin Saat Ini" :value="number_format(auth()->user()->points, 0, ',', '.')" icon="fa-solid fa-coins" tone="emerald" />
            <x-stat-card label="Total Poin Diperoleh" :value="number_format($totalEarned, 0, ',', '.')" icon="fa-solid fa-arrow-trend-up" tone="lime" />
            <x-stat-card label="Total Poin Digunakan" :value="number_format($totalSpent, 0, ',', '.')" icon="fa-solid fa-gift" tone="amber" />
        </div>

        @if ($transactions->isEmpty())
            <x-empty-state icon="fa-solid fa-coins" title="Belum ada transaksi poin" description="Poin akan tercatat di sini setelah setoran sampah Anda disetujui atau setelah Anda hadir di event komunitas." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Jenis</th>
                                <th class="px-5 py-3.5">Keterangan</th>
                                <th class="px-5 py-3.5 text-right">Poin</th>
                                <th class="px-5 py-3.5 text-right">Saldo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($transactions as $transaction)
                                <tr class="hover:bg-cream">
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $transaction->created_at->translatedFormat('d M Y · H:i') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex items-center gap-2 font-medium text-ink">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-muted-pill"><i class="{{ $transaction->type->icon() }}" aria-hidden="true"></i></span>
                                            {{ $transaction->type->label() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-muted">{{ $transaction->description }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold {{ $transaction->amount > 0 ? 'text-forest' : 'text-rose-500' }}">
                                        {{ $transaction->amount > 0 ? '+' : '−' }}{{ number_format(abs($transaction->amount), 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-ink">{{ number_format($transaction->balance_after, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$transactions" />
        @endif
    </div>
</x-layouts.dashboard>

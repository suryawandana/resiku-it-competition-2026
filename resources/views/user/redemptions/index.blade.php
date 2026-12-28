<x-layouts.dashboard title="Penukaran Saya">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Riwayat Penukaran Poin</h2>
                <p class="mt-1 text-sm text-muted">Pantau status penukaran hadiah yang Anda ajukan.</p>
            </div>
            <a href="{{ route('rewards.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                <x-icon name="gift" class="h-4 w-4" /> Tukar Poin Lagi
            </a>
        </div>

        @if ($redemptions->isEmpty())
            <x-empty-state icon="gift" title="Belum ada penukaran hadiah" description="Kumpulkan poin dari setoran sampah dan event komunitas, lalu tukarkan dengan produk daur ulang di katalog hadiah.">
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-deep">
                    <x-icon name="gift" class="h-4 w-4" /> Lihat Katalog Hadiah
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Hadiah</th>
                                <th class="px-5 py-3.5">Jumlah</th>
                                <th class="px-5 py-3.5">Total Poin</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Diproses Oleh</th>
                                <th class="px-5 py-3.5">Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($redemptions as $redemption)
                                <tr class="hover:bg-cream">
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ user_time($redemption->created_at, 'd M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="font-semibold text-ink">{{ $redemption->reward->name }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $redemption->quantity }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-ink">{{ number_format($redemption->total_points, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <x-status-badge :label="$redemption->status->label()" :classes="$redemption->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">
                                        @if ($redemption->processor)
                                            <p class="font-medium text-ink">{{ $redemption->processor->name }}</p>
                                            <p class="text-xs">{{ user_time($redemption->processed_at, 'd M Y · H:i') }}</p>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="max-w-xs px-5 py-4 text-muted">{{ $redemption->admin_notes ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$redemptions" />
        @endif
    </div>
</x-layouts.dashboard>

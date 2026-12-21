<x-layouts.dashboard title="Penukaran Saya">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Riwayat Penukaran Poin</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau status penukaran hadiah yang Anda ajukan.</p>
            </div>
            <a href="{{ route('rewards.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                <x-icon name="gift" class="h-4 w-4" /> Tukar Poin Lagi
            </a>
        </div>

        @if ($redemptions->isEmpty())
            <x-empty-state icon="fa-solid fa-gift" title="Belum ada penukaran hadiah" description="Kumpulkan poin dari setoran sampah dan event komunitas, lalu tukarkan dengan produk daur ulang di katalog hadiah.">
                <a href="{{ route('rewards.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    <x-icon name="gift" class="h-4 w-4" /> Lihat Katalog Hadiah
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Hadiah</th>
                                <th class="px-5 py-3.5">Jumlah</th>
                                <th class="px-5 py-3.5">Total Poin</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Catatan Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($redemptions as $redemption)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $redemption->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-lg"><i class="{{ $redemption->reward->icon }}" aria-hidden="true"></i></span>
                                            <span class="font-semibold text-slate-900">{{ $redemption->reward->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $redemption->quantity }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800">{{ number_format($redemption->total_points, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <x-status-badge :label="$redemption->status->label()" :classes="$redemption->status->badgeClasses()" />
                                    </td>
                                    <td class="max-w-xs px-5 py-4 text-slate-600">{{ $redemption->admin_notes ?: '—' }}</td>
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

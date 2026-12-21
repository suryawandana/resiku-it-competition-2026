<x-layouts.dashboard title="Riwayat Setoran">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Riwayat Setoran Sampah</h2>
                <p class="mt-1 text-sm text-slate-500">Semua pengajuan setoran sampah Anda beserta status verifikasinya.</p>
            </div>
            <a href="{{ route('deposits.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                <x-icon name="plus" class="h-4 w-4" /> Setor Sampah Baru
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Berat Disetujui" :value="number_format($approvedWeight, 1, ',', '.').' kg'" icon="fa-solid fa-scale-balanced" tone="emerald" />
            <x-stat-card label="Total Poin Diperoleh" :value="number_format($approvedPoints, 0, ',', '.')" icon="fa-solid fa-coins" tone="lime" />
            <x-stat-card label="Total Pengajuan" :value="number_format($deposits->total(), 0, ',', '.')" icon="fa-solid fa-clipboard-list" tone="sky" />
        </div>

        @if ($deposits->isEmpty())
            <x-empty-state icon="fa-solid fa-recycle" title="Belum ada setoran sampah" description="Mulai ajukan setoran sampah Anda dan kumpulkan poin untuk ditukarkan dengan produk daur ulang.">
                <a href="{{ route('deposits.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    <x-icon name="plus" class="h-4 w-4" /> Setor Sampah Sekarang
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Jenis Sampah</th>
                                <th class="px-5 py-3.5">Berat</th>
                                <th class="px-5 py-3.5">Poin</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($deposits as $deposit)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $deposit->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-lg"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                            <span class="font-semibold text-slate-900">{{ $deposit->wasteCategory->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold {{ $deposit->points_awarded > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $deposit->points_awarded > 0 ? '+'.number_format($deposit->points_awarded, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <a href="{{ route('deposits.show', $deposit) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">
                                            <x-icon name="eye" class="h-4 w-4" /> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$deposits" />
        @endif
    </div>
</x-layouts.dashboard>

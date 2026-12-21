<x-layouts.dashboard title="Verifikasi Setoran">
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Verifikasi Setoran Sampah</h2>
            <p class="mt-1 text-sm text-slate-500">Tinjau pengajuan setoran, masukkan berat aktual, lalu setujui untuk memberikan poin kepada pengguna.</p>
        </div>

        @php
            $tabs = [
                'all' => ['label' => 'Semua', 'count' => $counts['all']],
                'pending' => ['label' => 'Menunggu', 'count' => $counts['pending']],
                'approved' => ['label' => 'Disetujui', 'count' => $counts['approved']],
                'rejected' => ['label' => 'Ditolak', 'count' => $counts['rejected']],
            ];
        @endphp

        <div class="flex flex-wrap gap-2">
            @foreach ($tabs as $key => $tab)
                <a href="{{ route('admin.deposits.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-emerald-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($deposits->isEmpty())
            <x-empty-state icon="fa-solid fa-inbox" title="Tidak ada setoran pada filter ini" description="Setoran baru dari pengguna akan muncul di sini untuk diverifikasi." />
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5">Pengguna</th>
                                <th class="px-4 py-3.5">Jenis Sampah</th>
                                <th class="px-4 py-3.5">Berat</th>
                                <th class="px-4 py-3.5">Poin</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($deposits as $deposit)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-slate-900">{{ $deposit->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $deposit->user->email }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center gap-2 text-slate-700">
                                            <span class="text-lg"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                            {{ $deposit->wasteCategory->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold {{ $deposit->points_awarded > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $deposit->points_awarded > 0 ? '+'.number_format($deposit->points_awarded, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $deposit->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('admin.deposits.show', $deposit) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-semibold {{ $deposit->status->value === 'pending' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'text-slate-600 hover:bg-slate-100' }}">
                                            <x-icon name="eye" class="h-4 w-4" /> {{ $deposit->status->value === 'pending' ? 'Verifikasi' : 'Detail' }}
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

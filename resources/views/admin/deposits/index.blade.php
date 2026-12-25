<x-layouts.dashboard title="Verifikasi Setoran">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Verifikasi Setoran Sampah</h2>
            <p class="mt-1 text-sm text-muted">Tinjau pengajuan setoran, masukkan berat aktual, lalu setujui untuk memberikan poin kepada pengguna.</p>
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
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-forest text-white shadow-soft' : 'border border-hairline bg-white text-muted hover:bg-muted-pill' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-white/20 text-white' : 'bg-muted-pill text-muted' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($deposits->isEmpty())
            <x-empty-state icon="fa-solid fa-inbox" title="Tidak ada setoran pada filter ini" description="Setoran baru dari pengguna akan muncul di sini untuk diverifikasi." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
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
                        <tbody class="divide-y divide-hairline">
                            @foreach ($deposits as $deposit)
                                <tr class="hover:bg-cream">
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-ink">{{ $deposit->user->name }}</p>
                                        <p class="text-xs text-muted">{{ $deposit->user->email }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center gap-2 text-ink">
                                            <span class="text-lg"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                                            {{ $deposit->wasteCategory->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold {{ $deposit->points_awarded > 0 ? 'text-forest' : 'text-[#A9A59A]' }}">
                                        {{ $deposit->points_awarded > 0 ? '+'.number_format($deposit->points_awarded, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $deposit->created_at->translatedFormat('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('admin.deposits.show', $deposit) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-semibold {{ $deposit->status->value === 'pending' ? 'bg-butter text-forest hover:bg-muted-pill' : 'text-muted hover:bg-muted-pill' }}">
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

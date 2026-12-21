<x-layouts.dashboard title="Penukaran Poin">
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Penukaran Hadiah</h2>
            <p class="mt-1 text-sm text-slate-500">Setujui penukaran untuk mengurangi stok hadiah, atau tolak untuk mengembalikan poin pengguna.</p>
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
                <a href="{{ route('admin.redemptions.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-emerald-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($errors->any())
            <x-form-errors />
        @endif

        @if ($redemptions->isEmpty())
            <x-empty-state icon="fa-solid fa-box-open" title="Belum ada penukaran pada filter ini" description="Permintaan penukaran hadiah dari pengguna akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3.5">Pengguna</th>
                                <th class="px-4 py-3.5">Hadiah</th>
                                <th class="px-4 py-3.5">Total Poin</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($redemptions as $redemption)
                                <tr class="align-top hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-slate-900">{{ $redemption->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $redemption->user->email }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-lg"><i class="{{ $redemption->reward->icon }}" aria-hidden="true"></i></span>
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $redemption->reward->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $redemption->quantity }}x · stok hadiah saat ini {{ $redemption->reward->stock }}</p>
                                                @if ($redemption->notes)
                                                    <p class="mt-1 max-w-xs text-xs text-slate-500">Catatan pengguna: {{ $redemption->notes }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold text-slate-800">{{ number_format($redemption->total_points, 0, ',', '.') }} poin</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">{{ $redemption->created_at->translatedFormat('d M Y · H:i') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$redemption->status->label()" :classes="$redemption->status->badgeClasses()" />
                                        @if ($redemption->admin_notes)
                                            <p class="mt-1.5 max-w-[12rem] whitespace-normal text-xs text-slate-500">{{ $redemption->admin_notes }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        @if ($redemption->status->value === 'pending')
                                            <div class="inline-flex w-48 flex-col gap-2 text-left">
                                                <form method="POST" action="{{ route('admin.redemptions.approve', $redemption) }}" data-confirm="Setujui penukaran {{ $redemption->reward->name }} untuk {{ $redemption->user->name }}?" data-confirm-title="Setujui Penukaran" data-confirm-action="Ya, Setujui" data-confirm-tone="primary">
                                                    @csrf
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                                                        <x-icon name="check" class="h-4 w-4" /> Setujui Penukaran
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.redemptions.reject', $redemption) }}" data-confirm="Tolak penukaran ini dan kembalikan poin pengguna?" data-confirm-title="Tolak Penukaran" data-confirm-action="Ya, Tolak &amp; Kembalikan Poin" data-confirm-tone="danger">
                                                    @csrf
                                                    <input type="text" name="admin_notes" placeholder="Alasan penolakan (opsional)"
                                                           class="mb-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-800 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/20">
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                                        <x-icon name="x" class="h-4 w-4" /> Tolak &amp; Kembalikan Poin
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-500">{{ $redemption->processed_at?->translatedFormat('d M Y · H:i') }}</span>
                                        @endif
                                    </td>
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

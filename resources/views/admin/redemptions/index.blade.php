<x-layouts.dashboard title="Penukaran Poin">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Penukaran Hadiah</h2>
            <p class="mt-1 text-sm text-muted">Setujui penukaran untuk mengurangi stok hadiah, atau tolak untuk mengembalikan poin pengguna.</p>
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
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-forest text-white shadow-soft' : 'border border-hairline bg-white text-muted hover:bg-muted-pill' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ ($currentStatus ?? 'all') === $key || ($key === 'all' && ! $currentStatus) ? 'bg-white/20 text-white' : 'bg-muted-pill text-muted' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if ($errors->any())
            <x-form-errors />
        @endif

        @if ($redemptions->isEmpty())
            <x-empty-state icon="fa-solid fa-box-open" title="Belum ada penukaran pada filter ini" description="Permintaan penukaran hadiah dari pengguna akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3.5">Pengguna</th>
                                <th class="px-4 py-3.5">Hadiah</th>
                                <th class="px-4 py-3.5">Total Poin</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($redemptions as $redemption)
                                <tr class="align-top hover:bg-cream">
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="font-semibold text-ink">{{ $redemption->user->name }}</p>
                                        <p class="text-xs text-muted">{{ $redemption->user->email }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-butter text-lg"><i class="{{ $redemption->reward->icon }}" aria-hidden="true"></i></span>
                                            <div>
                                                <p class="font-semibold text-ink">{{ $redemption->reward->name }}</p>
                                                <p class="text-xs text-muted">{{ $redemption->quantity }}x · stok hadiah saat ini {{ $redemption->reward->stock }}</p>
                                                @if ($redemption->notes)
                                                    <p class="mt-1 max-w-xs text-xs text-muted">Catatan pengguna: {{ $redemption->notes }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold text-ink">{{ number_format($redemption->total_points, 0, ',', '.') }} poin</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $redemption->created_at->translatedFormat('d M Y · H:i') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <x-status-badge :label="$redemption->status->label()" :classes="$redemption->status->badgeClasses()" />
                                        @if ($redemption->admin_notes)
                                            <p class="mt-1.5 max-w-[12rem] whitespace-normal text-xs text-muted">{{ $redemption->admin_notes }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-right">
                                        @if ($redemption->status->value === 'pending')
                                            <div class="inline-flex w-48 flex-col gap-2 text-left">
                                                <form method="POST" action="{{ route('admin.redemptions.approve', $redemption) }}" data-confirm="Setujui penukaran {{ $redemption->reward->name }} untuk {{ $redemption->user->name }}?" data-confirm-title="Setujui Penukaran" data-confirm-action="Ya, Setujui" data-confirm-tone="primary">
                                                    @csrf
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-full bg-forest px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-forest-deep">
                                                        <x-icon name="check" class="h-4 w-4" /> Setujui Penukaran
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.redemptions.reject', $redemption) }}" data-confirm="Tolak penukaran ini dan kembalikan poin pengguna?" data-confirm-title="Tolak Penukaran" data-confirm-action="Ya, Tolak &amp; Kembalikan Poin" data-confirm-tone="danger">
                                                    @csrf
                                                    <input type="text" name="admin_notes" placeholder="Alasan penolakan (opsional)"
                                                           class="mb-1.5 w-full rounded-lg border border-hairline-strong bg-white px-3 py-1.5 text-xs text-ink outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/20">
                                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                        <x-icon name="x" class="h-4 w-4" /> Tolak &amp; Kembalikan Poin
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-muted">{{ $redemption->processed_at?->translatedFormat('d M Y · H:i') }}</span>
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

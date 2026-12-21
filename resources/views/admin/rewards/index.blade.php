<x-layouts.dashboard title="Katalog Hadiah">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Katalog Hadiah</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola produk daur ulang yang dapat ditukarkan dengan poin pengguna.</p>
            </div>
            <a href="{{ route('admin.rewards.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                <x-icon name="plus" class="h-4 w-4" /> Tambah Hadiah
            </a>
        </div>

        @if ($rewards->isEmpty())
            <x-empty-state icon="fa-solid fa-gift" title="Belum ada hadiah" description="Tambahkan produk olahan sampah ke katalog agar pengguna dapat menukarkan poinnya.">
                <a href="{{ route('admin.rewards.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah Hadiah
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Hadiah</th>
                                <th class="px-5 py-3.5">Harga</th>
                                <th class="px-5 py-3.5">Stok</th>
                                <th class="px-5 py-3.5">Penukaran</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rewards as $reward)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl"><i class="{{ $reward->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">{{ $reward->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $reward->category }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="font-semibold text-emerald-700">{{ number_format($reward->points_cost, 0, ',', '.') }} poin</p>
                                        <p class="mt-0.5 text-xs font-medium text-slate-500">Rp {{ number_format($reward->price, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $reward->stock }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $reward->redemptions_count }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($reward->is_active)
                                            <x-status-badge label="Aktif" classes="bg-emerald-50 text-emerald-700 ring-emerald-600/20" />
                                        @else
                                            <x-status-badge label="Nonaktif" classes="bg-slate-100 text-slate-600 ring-slate-500/20" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('admin.rewards.edit', $reward) }}" class="rounded-lg p-2 text-slate-500 hover:bg-emerald-50 hover:text-emerald-700" title="Ubah">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.rewards.destroy', $reward) }}" data-confirm="Hapus hadiah {{ $reward->name }}?" data-confirm-title="Hapus Hadiah" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$rewards" />
        @endif
    </div>
</x-layouts.dashboard>

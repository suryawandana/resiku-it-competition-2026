<x-layouts.dashboard title="Kategori Sampah">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Kategori Sampah</h2>
                <p class="mt-1 text-sm text-slate-500">Atur jenis sampah yang diterima beserta nilai poin per satuan.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                <x-icon name="plus" class="h-4 w-4" /> Tambah Kategori
            </a>
        </div>

        @if ($categories->isEmpty())
            <x-empty-state icon="fa-solid fa-tags" title="Belum ada kategori sampah" description="Tambahkan kategori sampah pertama agar pengguna dapat mengajukan setoran.">
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah Kategori
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Kategori</th>
                                <th class="px-5 py-3.5">Poin / Satuan</th>
                                <th class="px-5 py-3.5">Total Setoran</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($categories as $category)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">{{ $category->name }}</p>
                                                <p class="max-w-md truncate text-xs text-slate-500">{{ $category->description ?: '—' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
                                            {{ number_format($category->points_per_unit, 0, ',', '.') }} poin / {{ $category->unit }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $category->waste_deposits_count }} setoran</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg p-2 text-slate-500 hover:bg-emerald-50 hover:text-emerald-700" title="Ubah">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" data-confirm-title="Hapus Kategori" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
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

            <x-pagination :paginator="$categories" />
        @endif
    </div>
</x-layouts.dashboard>

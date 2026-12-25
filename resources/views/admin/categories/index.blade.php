<x-layouts.dashboard title="Kategori Sampah">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Kategori Sampah</h2>
                <p class="mt-1 text-sm text-muted">Atur jenis sampah yang diterima beserta nilai poin per satuan.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                <x-icon name="plus" class="h-4 w-4" /> Tambah Kategori
            </a>
        </div>

        @if ($categories->isEmpty())
            <x-empty-state icon="fa-solid fa-tags" title="Belum ada kategori sampah" description="Tambahkan kategori sampah pertama agar pengguna dapat mengajukan setoran.">
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-deep">
                    <x-icon name="plus" class="h-4 w-4" /> Tambah Kategori
                </a>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3.5">Kategori</th>
                                <th class="px-5 py-3.5">Poin / Satuan</th>
                                <th class="px-5 py-3.5">Total Setoran</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($categories as $category)
                                <tr class="hover:bg-cream">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-butter text-xl"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $category->name }}</p>
                                                <p class="max-w-md truncate text-xs text-muted">{{ $category->description ?: '—' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-full bg-butter px-2.5 py-1 text-xs font-semibold text-forest ring-1 ring-inset ring-forest/15">
                                            {{ number_format($category->points_per_unit, 0, ',', '.') }} poin / {{ $category->unit }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $category->waste_deposits_count }} setoran</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-1">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg p-2 text-muted hover:bg-muted-pill hover:text-forest" title="Ubah">
                                                <x-icon name="edit" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" data-confirm-title="Hapus Kategori" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg p-2 text-muted hover:bg-rose-50 hover:text-rose-600" title="Hapus">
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

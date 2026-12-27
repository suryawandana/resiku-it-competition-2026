@csrf
@if ($category->exists)
    @method('PUT')
@endif

<x-form-errors />

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="mb-1.5 block text-sm font-semibold text-ink">Nama Kategori</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required placeholder="Contoh: Plastik PET"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="icon" class="mb-1.5 block text-sm font-semibold text-ink">Ikon Kategori</label>
        <select id="icon" name="icon" required
                class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
            @foreach (config('icons.categories') as $value => $label)
                <option value="{{ $value }}" @selected(old('icon', $category->icon ?? 'recycle') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1.5 text-xs text-muted">Ikon diambil dari koleksi SVG lokal aplikasi.</p>
        @error('icon') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="unit" class="mb-1.5 block text-sm font-semibold text-ink">Satuan</label>
        <input id="unit" name="unit" type="text" value="{{ old('unit', $category->unit) }}" required placeholder="kg / liter / pcs"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('unit') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="points_per_unit" class="mb-1.5 block text-sm font-semibold text-ink">Poin per Satuan</label>
        <input id="points_per_unit" name="points_per_unit" type="number" min="1" value="{{ old('points_per_unit', $category->points_per_unit) }}" required placeholder="Contoh: 500"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        <p class="mt-1.5 text-xs text-muted">Poin = berat aktual (satuan) × poin per satuan, dibulatkan ke bawah.</p>
        @error('points_per_unit') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-semibold text-ink">Deskripsi <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
        <textarea id="description" name="description" rows="3" placeholder="Contoh: Botol plastik bening, bersih, dan tanpa tutup."
                  class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('description', $category->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center rounded-xl border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
        <x-icon name="check" class="h-4 w-4" /> {{ $category->exists ? 'Simpan Perubahan' : 'Tambah Kategori' }}
    </button>
</div>

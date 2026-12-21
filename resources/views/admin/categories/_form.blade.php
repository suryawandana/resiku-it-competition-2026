@csrf
@if ($category->exists)
    @method('PUT')
@endif

<x-form-errors />

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Kategori</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required placeholder="Contoh: Plastik PET"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="icon" class="mb-1.5 block text-sm font-semibold text-slate-700">Ikon (Font Awesome)</label>
        <input id="icon" name="icon" type="text" value="{{ old('icon', $category->icon) }}" required maxlength="60" placeholder="fa-solid fa-recycle"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-mono text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        <p class="mt-1.5 text-xs text-slate-500">Gunakan kelas Font Awesome, contoh: <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">fa-solid fa-recycle</code></p>
        @error('icon') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="unit" class="mb-1.5 block text-sm font-semibold text-slate-700">Satuan</label>
        <input id="unit" name="unit" type="text" value="{{ old('unit', $category->unit) }}" required placeholder="kg / liter / pcs"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('unit') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="points_per_unit" class="mb-1.5 block text-sm font-semibold text-slate-700">Poin per Satuan</label>
        <input id="points_per_unit" name="points_per_unit" type="number" min="1" value="{{ old('points_per_unit', $category->points_per_unit) }}" required placeholder="Contoh: 500"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        <p class="mt-1.5 text-xs text-slate-500">Poin = berat aktual (satuan) × poin per satuan, dibulatkan ke bawah.</p>
        @error('points_per_unit') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
        <textarea id="description" name="description" rows="3" placeholder="Contoh: Botol plastik bening, bersih, dan tanpa tutup."
                  class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $category->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
        <x-icon name="check" class="h-4 w-4" /> {{ $category->exists ? 'Simpan Perubahan' : 'Tambah Kategori' }}
    </button>
</div>

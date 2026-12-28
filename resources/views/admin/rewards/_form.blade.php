@csrf
@if ($reward->exists)
    @method('PUT')
@endif

<x-form-errors />

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="name" class="mb-1.5 block text-sm font-semibold text-ink">Nama Hadiah</label>
        <input id="name" name="name" type="text" value="{{ old('name', $reward->name) }}" required placeholder="Contoh: Kursi Anyaman"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="mb-1.5 block text-sm font-semibold text-ink">Kategori</label>
        <select id="category" name="category" required
                class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
            @foreach (['Furnitur', 'Dekorasi', 'Aksesoris', 'Kebutuhan Rumah', 'Pertanian', 'Lainnya'] as $category)
                <option value="{{ $category }}" @selected(old('category', $reward->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="mb-1.5 block text-sm font-semibold text-ink">Gambar Produk</label>
        @if ($reward->image)
            <div class="mb-3 flex items-center gap-3 rounded-2xl border border-hairline bg-cream p-3">
                <span class="flex h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-butter">
                    <x-upload-image :path="$reward->image" :alt="$reward->name" />
                </span>
                <div class="text-xs text-muted">
                    <p class="font-semibold text-ink">Gambar saat ini</p>
                    <p class="mt-0.5">Unggah gambar baru untuk menggantinya.</p>
                </div>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @required(! $reward->exists)
               class="block w-full cursor-pointer rounded-xl border border-hairline-strong bg-white text-sm text-muted file:mr-4 file:cursor-pointer file:border-0 file:bg-butter file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-forest-deep hover:file:bg-[#F4E7BE] focus:outline-none">
        <p class="mt-1.5 text-xs text-muted">Format JPG, PNG, atau WebP. Maksimal 2 MB. {{ $reward->exists ? 'Biarkan kosong jika tidak ingin mengganti gambar.' : 'Gambar akan tampil pada kartu produk.' }}</p>
        @error('image') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-semibold text-ink">Deskripsi</label>
        <textarea id="description" name="description" rows="3" required placeholder="Jelaskan bahan daur ulang dan ukuran produk."
                  class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('description', $reward->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="points_cost" class="mb-1.5 block text-sm font-semibold text-ink">Harga Poin</label>
        <input id="points_cost" name="points_cost" type="number" min="1" value="{{ old('points_cost', $reward->points_cost) }}" required placeholder="2500"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('points_cost') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="price" class="mb-1.5 block text-sm font-semibold text-ink">Harga Jual (Rp)</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-medium text-[#A9A59A]">Rp</span>
            <input id="price" name="price" type="number" min="1" value="{{ old('price', $reward->price) }}" required placeholder="25000"
                   class="w-full rounded-xl border border-hairline-strong bg-white py-2.5 pl-10 pr-4 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        </div>
        <p class="mt-1.5 text-xs text-muted">Harga jika pengguna membeli produk dengan uang, terpisah dari harga poin.</p>
        @error('price') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="stock" class="mb-1.5 block text-sm font-semibold text-ink">Stok</label>
        <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $reward->stock ?? 0) }}" required placeholder="10"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('stock') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2.5 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $reward->is_active ?? true))
                   class="h-4 w-4 accent-forest rounded border-hairline-strong text-forest focus:ring-forest">
            Tampilkan hadiah ini di katalog pengguna
        </label>
        @error('is_active') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.rewards.index') }}" class="inline-flex items-center justify-center rounded-xl border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
        <x-icon name="check" class="h-4 w-4" /> {{ $reward->exists ? 'Simpan Perubahan' : 'Tambah Hadiah' }}
    </button>
</div>

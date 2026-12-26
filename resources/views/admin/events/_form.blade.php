@csrf
@if ($event->exists)
    @method('PUT')
@endif

<x-form-errors />

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="title" class="mb-1.5 block text-sm font-semibold text-ink">Judul Event</label>
        <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required placeholder="Contoh: Aksi Tanam 200 Pohon di Lahan Kritis"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('title') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="image" class="mb-1.5 block text-sm font-semibold text-ink">Gambar Event</label>
        @if ($event->image)
            <div class="mb-3 flex items-center gap-3 rounded-2xl border border-hairline bg-cream p-3">
                <span class="flex h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-butter">
                    <x-upload-image :path="$event->image" :alt="$event->title" />
                </span>
                <div class="text-xs text-muted">
                    <p class="font-semibold text-ink">Gambar saat ini</p>
                    <p class="mt-0.5">Unggah gambar baru untuk menggantinya.</p>
                </div>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @required(! $event->exists)
               class="block w-full cursor-pointer rounded-xl border border-hairline-strong bg-white text-sm text-muted file:mr-4 file:cursor-pointer file:border-0 file:bg-butter file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-forest-deep hover:file:bg-[#F4E7BE] focus:outline-none">
        <p class="mt-1.5 text-xs text-muted">Format JPG, PNG, atau WebP. Maksimal 2 MB. {{ $event->exists ? 'Biarkan kosong jika tidak ingin mengganti gambar.' : 'Gambar akan tampil pada kartu dan detail event.' }}</p>
        @error('image') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="points_reward" class="mb-1.5 block text-sm font-semibold text-ink">Poin Kehadiran</label>
        <input id="points_reward" name="points_reward" type="number" min="0" value="{{ old('points_reward', $event->points_reward) }}" required placeholder="200"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('points_reward') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-semibold text-ink">Deskripsi Kegiatan</label>
        <textarea id="description" name="description" rows="4" required placeholder="Jelaskan tujuan, agenda, dan hal yang perlu dibawa peserta."
                  class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('description', $event->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="location" class="mb-1.5 block text-sm font-semibold text-ink">Lokasi</label>
        <input id="location" name="location" type="text" value="{{ old('location', $event->location) }}" required placeholder="Contoh: Lahan Konservasi Sukamaju, Bandung"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('location') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="starts_at" class="mb-1.5 block text-sm font-semibold text-ink">Tanggal &amp; Waktu</label>
        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('starts_at') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quota" class="mb-1.5 block text-sm font-semibold text-ink">Kuota Peserta <span class="font-normal text-[#A9A59A]">(kosongkan jika tidak terbatas)</span></label>
        <input id="quota" name="quota" type="number" min="1" value="{{ old('quota', $event->quota) }}" placeholder="50"
               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
        @error('quota') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2.5 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->is_active ?? true))
                   class="h-4 w-4 accent-forest rounded border-hairline-strong text-forest focus:ring-forest">
            Buka pendaftaran event ini untuk pengguna
        </label>
        @error('is_active') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center justify-center rounded-xl border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
        <x-icon name="check" class="h-4 w-4" /> {{ $event->exists ? 'Simpan Perubahan' : 'Buat Event' }}
    </button>
</div>

@csrf
@if ($event->exists)
    @method('PUT')
@endif

<x-form-errors />

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Judul Event</label>
        <input id="title" name="title" type="text" value="{{ old('title', $event->title) }}" required placeholder="Contoh: Aksi Tanam 200 Pohon di Lahan Kritis"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('title') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="icon" class="mb-1.5 block text-sm font-semibold text-slate-700">Ikon (Font Awesome)</label>
        <input id="icon" name="icon" type="text" value="{{ old('icon', $event->icon) }}" required maxlength="60" placeholder="fa-solid fa-tree"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-mono text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        <p class="mt-1.5 text-xs text-slate-500">Gunakan kelas Font Awesome, contoh: <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[11px]">fa-solid fa-tree</code></p>
        @error('icon') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="points_reward" class="mb-1.5 block text-sm font-semibold text-slate-700">Poin Kehadiran</label>
        <input id="points_reward" name="points_reward" type="number" min="0" value="{{ old('points_reward', $event->points_reward) }}" required placeholder="200"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('points_reward') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi Kegiatan</label>
        <textarea id="description" name="description" rows="4" required placeholder="Jelaskan tujuan, agenda, dan hal yang perlu dibawa peserta."
                  class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $event->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-700">Lokasi</label>
        <input id="location" name="location" type="text" value="{{ old('location', $event->location) }}" required placeholder="Contoh: Lahan Konservasi Sukamaju, Bandung"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('location') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="starts_at" class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal &amp; Waktu</label>
        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('starts_at') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quota" class="mb-1.5 block text-sm font-semibold text-slate-700">Kuota Peserta <span class="font-normal text-slate-400">(kosongkan jika tidak terbatas)</span></label>
        <input id="quota" name="quota" type="number" min="1" value="{{ old('quota', $event->quota) }}" placeholder="50"
               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
        @error('quota') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="sm:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->is_active ?? true))
                   class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            Buka pendaftaran event ini untuk pengguna
        </label>
        @error('is_active') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.events.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
        <x-icon name="check" class="h-4 w-4" /> {{ $event->exists ? 'Simpan Perubahan' : 'Buat Event' }}
    </button>
</div>

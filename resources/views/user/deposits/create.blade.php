<x-layouts.dashboard title="Setor Sampah">
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <a href="{{ route('deposits.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke riwayat setoran
            </a>
            <h2 class="mt-3 text-xl font-bold tracking-tight text-slate-900">Ajukan Setoran Sampah</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih jenis sampah dan masukkan perkiraan berat. Admin akan menimbang sampah Anda saat tiba di bank sampah.</p>
        </div>

        <div class="rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-900">
            <p class="font-semibold">Bagaimana alur setornya?</p>
            <ol class="mt-2 list-inside list-decimal space-y-1 text-sky-800">
                <li>Ajukan setoran melalui formulir ini.</li>
                <li>Bawa sampah yang sudah dipilah ke bank sampah untuk ditimbang admin.</li>
                <li>Setelah disetujui, poin otomatis masuk ke akun Anda sesuai berat aktual.</li>
            </ol>
        </div>

        <form id="deposit-form" method="POST" action="{{ route('deposits.store') }}" class="space-y-6">
            @csrf

            <x-form-errors />

            <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="text-base font-bold text-slate-900">1. Pilih Jenis Sampah</h3>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($categories as $category)
                        <label class="relative flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-emerald-300 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50/60 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                            <input type="radio" name="waste_category_id" value="{{ $category->id }}"
                                   data-points="{{ $category->points_per_unit }}" data-unit="{{ $category->unit }}"
                                   @checked(old('waste_category_id') == $category->id)
                                   class="sr-only" required>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-2xl"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-slate-900">{{ $category->name }}</span>
                                <span class="mt-0.5 block text-xs text-slate-500">{{ $category->description }}</span>
                                <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">
                                    {{ number_format($category->points_per_unit, 0, ',', '.') }} poin / {{ $category->unit }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('waste_category_id')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="text-base font-bold text-slate-900">2. Perkiraan Berat &amp; Catatan</h3>
                <div class="mt-4 grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="weight" class="mb-1.5 block text-sm font-semibold text-slate-700">Perkiraan berat (kg)</label>
                        <div class="relative">
                            <input id="weight" name="weight" type="number" step="0.1" min="0.1" max="1000" value="{{ old('weight') }}" required
                                   placeholder="Contoh: 2.5"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 pr-12 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm font-medium text-slate-400">kg</span>
                        </div>
                        @error('weight')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Contoh: botol sudah dicuci dan dipisahkan dari tutupnya"
                                  class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex flex-col items-start justify-between gap-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-lime-50 p-5 ring-1 ring-inset ring-emerald-600/10 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-medium text-emerald-900/70">Estimasi poin yang akan Anda terima</p>
                        <p class="mt-1 text-2xl font-bold tracking-tight text-emerald-800">
                            <span id="estimated-points">0</span> poin
                        </p>
                        <p class="mt-0.5 text-xs text-emerald-900/60">Estimasi berdasarkan perkiraan berat. Poin final dihitung dari berat aktual saat verifikasi admin.</p>
                    </div>
                    <span class="text-emerald-600"><x-icon name="coins" class="h-8 w-8" /></span>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('deposits.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700">
                    <x-icon name="recycle" class="h-4 w-4" /> Kirim Pengajuan Setoran
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>

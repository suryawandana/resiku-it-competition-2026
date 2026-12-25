<x-layouts.dashboard title="Setor Sampah">
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <a href="{{ route('deposits.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke riwayat setoran
            </a>
            <h2 class="mt-3 text-[20px] font-semibold tracking-tight text-ink">Ajukan Setoran Sampah</h2>
            <p class="mt-1 text-sm text-muted">Pilih jenis sampah dan masukkan perkiraan berat. Admin akan menimbang sampah Anda saat tiba di bank sampah.</p>
        </div>

        <div class="rounded-2xl border border-hairline bg-butter p-5 text-sm text-ink">
            <p class="flex items-center gap-2 font-semibold"><x-icon name="info" class="h-4 w-4 text-forest" /> Bagaimana alur setornya?</p>
            <ol class="mt-2 list-inside list-decimal space-y-1 leading-relaxed text-muted">
                <li>Ajukan setoran melalui formulir ini.</li>
                <li>Bawa sampah yang sudah dipilah ke bank sampah untuk ditimbang admin.</li>
                <li>Setelah disetujui, poin otomatis masuk ke akun Anda sesuai berat aktual.</li>
            </ol>
        </div>

        <form id="deposit-form" method="POST" action="{{ route('deposits.store') }}" class="space-y-6">
            @csrf

            <x-form-errors />

            <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <h3 class="text-base font-semibold text-ink">1. Pilih Jenis Sampah</h3>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($categories as $category)
                        <label class="relative flex cursor-pointer items-start gap-3 rounded-2xl border border-hairline p-4 transition hover:border-hairline-strong has-[:checked]:border-forest has-[:checked]:bg-muted-pill has-[:checked]:ring-2 has-[:checked]:ring-forest/15">
                            <input type="radio" name="waste_category_id" value="{{ $category->id }}"
                                   data-points="{{ $category->points_per_unit }}" data-unit="{{ $category->unit }}"
                                   @checked(old('waste_category_id') == $category->id)
                                   class="sr-only" required>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-butter text-2xl"><i class="{{ $category->icon }}" aria-hidden="true"></i></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-ink">{{ $category->name }}</span>
                                <span class="mt-0.5 block text-xs text-muted">{{ $category->description }}</span>
                                <span class="mt-2 inline-flex rounded-full bg-butter px-2.5 py-0.5 text-xs font-semibold text-forest-deep">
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

            <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                <h3 class="text-base font-semibold text-ink">2. Perkiraan Berat &amp; Catatan</h3>
                <div class="mt-4 grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="weight" class="mb-1.5 block text-sm font-semibold text-ink">Perkiraan berat (kg)</label>
                        <div class="relative">
                            <input id="weight" name="weight" type="number" step="0.1" min="0.1" max="1000" value="{{ old('weight') }}" required
                                   placeholder="Contoh: 2.5"
                                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 pr-12 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
                            <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm font-medium text-[#A9A59A]">kg</span>
                        </div>
                        @error('weight')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="notes" class="mb-1.5 block text-sm font-semibold text-ink">Catatan <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Contoh: botol sudah dicuci dan dipisahkan dari tutupnya"
                                  class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex flex-col items-start justify-between gap-4 rounded-2xl bg-butter p-5 ring-1 ring-inset ring-hairline-strong/70 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-medium text-forest-deep/70">Estimasi poin yang akan Anda terima</p>
                        <p class="mt-1 text-2xl font-semibold tracking-tight text-forest-deep">
                            <span id="estimated-points">0</span> poin
                        </p>
                        <p class="mt-0.5 text-xs text-forest-deep/60">Estimasi berdasarkan perkiraan berat. Poin final dihitung dari berat aktual saat verifikasi admin.</p>
                    </div>
                    <span class="text-forest"><x-icon name="coins" class="h-8 w-8" /></span>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('deposits.index') }}" class="inline-flex items-center justify-center rounded-xl border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep">
                    <x-icon name="recycle" class="h-4 w-4" /> Kirim Pengajuan Setoran
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>

<x-layouts.dashboard title="Tambah Akun">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pengguna
        </a>
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Tambah Akun Baru</h2>
            <p class="mt-1 text-sm text-muted">Buat akun pengguna atau administrator tambahan.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @csrf

            <x-form-errors />

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-ink">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="Contoh: Raka Pratama"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-semibold text-ink">Peran</label>
                    <select id="role" name="role" required
                            class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                        <option value="user" @selected(old('role', 'user') === 'user')>Pengguna</option>
                        <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                    </select>
                    @error('role') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-ink">Kata sandi</label>
                    <input id="password" name="password" type="password" required placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('password') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-ink">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="Ketik ulang kata sandi"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-ink">Nomor telepon <span class="font-normal text-muted">(opsional)</span></label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="0812xxxxxxx"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('phone') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-ink">Alamat <span class="font-normal text-muted">(opsional)</span></label>
                    <textarea id="address" name="address" rows="2" placeholder="Alamat tempat tinggal"
                              class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('address') }}</textarea>
                    @error('address') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-full border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                    <x-icon name="check" class="h-4 w-4" /> Buat Akun
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>

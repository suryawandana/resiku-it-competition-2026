<x-layouts.dashboard title="Pengaturan Akun">
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Pengaturan Akun</h2>
            <p class="mt-1 text-sm text-muted">Kelola informasi profil, foto, dan akun Anda.</p>
        </div>

        @if ($errors->any())
            <x-form-errors />
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @csrf
            @method('PUT')

            <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                @if ($user->avatar)
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full object-cover ring-4 ring-muted-pill">
                @else
                    <span class="flex h-20 w-20 items-center justify-center rounded-full bg-butter text-2xl font-semibold text-forest-deep ring-4 ring-muted-pill">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-ink">Foto Profil</p>
                    <p class="mt-0.5 text-xs text-muted">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
                           class="mt-3 block w-full cursor-pointer text-sm text-muted file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-butter file:px-4 file:py-2 file:text-sm file:font-semibold file:text-forest-deep hover:file:bg-[#F4E7BE] focus:outline-none">
                    @error('avatar') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-ink">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-ink">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-ink">Nomor telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxx"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('phone') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-semibold text-ink">Peran</label>
                    @if ($user->isAdmin())
                        <select id="role" name="role" required
                                class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                            <option value="admin" @selected(old('role', $user->role->value) === 'admin')>Administrator</option>
                            <option value="user" @selected(old('role', $user->role->value) === 'user')>Pengguna</option>
                        </select>
                        <p class="mt-1.5 text-xs text-muted">Administrator dapat mengubah perannya sendiri selama masih ada administrator lain.</p>
                        @error('role') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                    @else
                        <input id="role" type="text" value="{{ $user->role->label() }}" disabled
                               class="w-full cursor-not-allowed rounded-xl border border-hairline-strong bg-muted-pill px-4 py-2.5 text-sm text-muted">
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-ink">Alamat</label>
                    <textarea id="address" name="address" rows="3" placeholder="Alamat tempat tinggal"
                              class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('address', $user->address) }}</textarea>
                    @error('address') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                    <x-icon name="check" class="h-4 w-4" /> Simpan Perubahan
                </button>
            </div>
        </form>

        <div class="rounded-2xl border border-rose-200 bg-rose-50/60 p-5 shadow-soft sm:p-6">
            <h3 class="text-[16px] font-semibold text-rose-900">Zona Berbahaya</h3>
            <p class="mt-1 text-[13px] leading-relaxed text-rose-800/80">Menghapus akun akan menghapus seluruh data Anda secara permanen, termasuk setoran, poin, penukaran, pembelian, dan pendaftaran event. Tindakan ini tidak dapat dibatalkan.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" data-confirm="Yakin ingin menghapus akun Anda secara permanen? Seluruh data akan hilang dan tidak dapat dikembalikan." data-confirm-title="Hapus Akun Saya" data-confirm-action="Ya, Hapus Akun" data-confirm-tone="danger" class="mt-4">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full border border-rose-200 bg-white px-5 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                    <x-icon name="trash" class="h-4 w-4" /> Hapus Akun Saya
                </button>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

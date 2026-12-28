<x-layouts.dashboard title="Ubah Akun">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pengguna
        </a>
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Ubah Akun</h2>
            <p class="mt-1 text-sm text-muted">Perbarui identitas, peran, dan kontak akun {{ $user->name }}.</p>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @csrf
            @method('PUT')

            <x-form-errors />

            <div class="mb-6 flex items-center gap-4 rounded-2xl border border-hairline bg-cream p-4">
                @if ($user->avatar)
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-14 w-14 rounded-full object-cover">
                @else
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-butter text-lg font-semibold text-forest-deep">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                @endif
                <div class="min-w-0">
                    <p class="font-semibold text-ink">{{ $user->name }}</p>
                    <p class="text-xs text-muted">{{ $user->email }} · {{ number_format($user->points, 0, ',', '.') }} poin</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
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
                    <label for="role" class="mb-1.5 block text-sm font-semibold text-ink">Peran</label>
                    <select id="role" name="role" required
                            class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                        <option value="user" @selected(old('role', $user->role->value) === 'user')>Pengguna</option>
                        <option value="admin" @selected(old('role', $user->role->value) === 'admin')>Administrator</option>
                    </select>
                    @error('role') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-semibold text-ink">Nomor telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxx"
                           class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    @error('phone') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="address" class="mb-1.5 block text-sm font-semibold text-ink">Alamat</label>
                    <textarea id="address" name="address" rows="3" placeholder="Alamat tempat tinggal"
                              class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('address', $user->address) }}</textarea>
                    @error('address') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-full border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                    <x-icon name="check" class="h-4 w-4" /> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.dashboard>

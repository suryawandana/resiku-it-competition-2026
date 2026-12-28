<x-layouts.auth title="Daftar">
    <div>
        <h1 class="text-[24px] font-semibold tracking-tight text-ink sm:text-[28px]">Buat akun Resiku</h1>
        <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Mulai setor sampah, kumpulkan poin, dan ikut menjaga lingkungan bersama komunitas.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-4">
        @csrf
        <input type="hidden" name="timezone" id="register-timezone" data-auto-timezone value="{{ old('timezone') }}">

        <div>
            <label for="name" class="mb-1.5 block text-[13px] font-semibold text-ink">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Budi Santoso"
                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
            @error('name')
                <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-[13px] font-semibold text-ink">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
            @error('email')
                <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="phone" class="mb-1.5 block text-[13px] font-semibold text-ink">Nomor telepon <span class="font-normal text-muted">(opsional)</span></label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" autocomplete="tel"
                       placeholder="0812xxxxxxx"
                       class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
                @error('phone')
                    <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-[13px] font-semibold text-ink">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
                @error('password')
                    <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-[13px] font-semibold text-ink">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   placeholder="Ketik ulang kata sandi"
                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
        </div>

        <div>
            <label for="address" class="mb-1.5 block text-[13px] font-semibold text-ink">Alamat <span class="font-normal text-muted">(opsional)</span></label>
            <textarea id="address" name="address" rows="2"
                      placeholder="Alamat tempat tinggal Anda"
                      class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('address') }}</textarea>
            @error('address')
                <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep focus:outline-none focus:ring-2 focus:ring-forest focus:ring-offset-2">
            Daftar Sekarang
        </button>
    </form>

    <p class="mt-6 text-center text-[13px] text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-forest hover:text-forest-deep">Masuk di sini</a>
    </p>
</x-layouts.auth>

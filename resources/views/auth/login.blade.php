<x-layouts.auth title="Masuk">
    <div>
        <h1 class="text-[24px] font-semibold tracking-tight text-ink sm:text-[28px]">Masuk ke akun Anda</h1>
        <p class="mt-2 text-[13.5px] leading-relaxed text-muted">Kelola setoran sampah, poin, dan event komunitas Anda di satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-7 space-y-5">
        @csrf
        <input type="hidden" name="timezone" id="login-timezone" data-auto-timezone value="{{ old('timezone') }}">

        <div>
            <label for="email" class="mb-1.5 block text-[13px] font-semibold text-ink">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
            @error('email')
                <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-[13px] font-semibold text-ink">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none transition placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">
            @error('password')
                <p class="mt-1.5 text-[13px] text-rose-700">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-[13px] text-muted">
            <input type="checkbox" name="remember" value="1" class="accent-forest h-4 w-4 rounded border-hairline-strong text-forest focus:ring-forest">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="w-full rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 transition hover:bg-forest-deep focus:outline-none focus:ring-2 focus:ring-forest focus:ring-offset-2">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-[13px] text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-forest hover:text-forest-deep">Daftar sekarang</a>
    </p>
</x-layouts.auth>

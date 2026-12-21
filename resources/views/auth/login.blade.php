<x-layouts.auth title="Masuk">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Masuk ke akun Anda</h1>
        <p class="mt-2 text-sm text-slate-500">Kelola setoran sampah, poin, dan event komunitas Anda di satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            @error('email')
                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
            @error('password')
                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            Masuk
        </button>
    </form>

    <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 text-sm">
        <p class="font-semibold text-emerald-900">Akun demo untuk mencoba aplikasi</p>
        <dl class="mt-2 space-y-1 text-emerald-800">
            <div class="flex items-center justify-between gap-2">
                <dt>Admin</dt>
                <dd class="font-mono text-xs">admin@resiku.id / password</dd>
            </div>
            <div class="flex items-center justify-between gap-2">
                <dt>Pengguna</dt>
                <dd class="font-mono text-xs">budi@resiku.id / password</dd>
            </div>
        </dl>
    </div>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-800">Daftar sekarang</a>
    </p>
</x-layouts.auth>

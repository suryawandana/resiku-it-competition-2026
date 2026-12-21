<x-layouts.dashboard title="Detail Pesanan">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pembelian
        </a>

        <div class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600"><i class="{{ $purchase->reward->icon }}" aria-hidden="true"></i></span>
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $purchase->code() }} · {{ $purchase->created_at->translatedFormat('d F Y · H:i') }}</p>
                        <h2 class="mt-0.5 text-xl font-bold text-slate-900">{{ $purchase->reward->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $purchase->quantity }}x @ Rp {{ number_format($purchase->reward->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                <x-status-badge :label="$purchase->status->label()" :classes="$purchase->status->badgeClasses()" class="self-start sm:self-center" />
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Total Harga</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Jumlah {{ $purchase->quantity }} produk</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Metode Pembayaran</p>
                    <p class="mt-1 flex items-center gap-2 text-sm font-bold text-slate-900">
                        <i class="{{ $purchase->payment_method->icon() }} text-amber-600" aria-hidden="true"></i>
                        {{ $purchase->payment_method->label() }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $purchase->payment_method->description() }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Catatan Anda</p>
                    <p class="mt-1 text-sm text-slate-700">{{ $purchase->notes ?: 'Tidak ada catatan.' }}</p>
                </div>
            </div>
        </div>

        @if ($purchase->status->value === 'pending')
            <div class="overflow-hidden rounded-2xl border border-amber-200 bg-amber-50/60 shadow-sm">
                <div class="flex items-center gap-3 border-b border-amber-200/70 px-5 py-4 sm:px-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-100 text-amber-700"><x-icon name="clock" class="h-5 w-5" /></span>
                    <div>
                        <h3 class="font-bold text-amber-950">Instruksi Pembayaran</h3>
                        <p class="text-xs text-amber-800/80">Selesaikan pembayaran sebesar <span class="font-bold">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</span> agar pesanan dapat diproses.</p>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if ($purchase->payment_method->value === 'bank_transfer')
                        <div class="rounded-2xl border border-amber-200 bg-white p-5">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-600"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></span>
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Transfer Bank</p>
                                        <p class="text-base font-bold text-slate-900">Bank BCA <span class="font-mono tracking-wide">1234567890</span></p>
                                        <p class="text-sm text-slate-500">a.n. Yayasan Resiku Peduli Lingkungan</p>
                                    </div>
                                </div>
                                <div class="rounded-xl bg-amber-50 px-4 py-3 text-center ring-1 ring-inset ring-amber-600/10">
                                    <p class="text-xs font-medium text-amber-700/70">Nominal transfer</p>
                                    <p class="text-lg font-bold text-amber-800">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                                Transfer tepat sesuai nominal dan cantumkan kode pesanan <span class="font-mono font-semibold text-slate-800">{{ $purchase->code() }}</span> pada berita transfer. Setelah itu, tunjukkan bukti transfer kepada admin Bank Sampah Resiku untuk konfirmasi pembayaran.
                            </p>
                        </div>
                    @elseif ($purchase->payment_method->value === 'qris')
                        <div class="flex flex-col items-center gap-5 rounded-2xl border border-amber-200 bg-white p-5 sm:flex-row sm:items-center">
                            <div class="flex h-32 w-32 shrink-0 items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 text-6xl text-slate-700">
                                <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-base font-bold text-slate-900">Pembayaran QRIS</p>
                                <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                    Tunjukkan halaman ini ke kasir Bank Sampah Resiku, lalu pindai kode QRIS yang tersedia di kasir dengan aplikasi pembayaran Anda.
                                </p>
                                <p class="mt-3 inline-flex rounded-xl bg-amber-50 px-4 py-2 text-base font-bold text-amber-800 ring-1 ring-inset ring-amber-600/10">
                                    Rp {{ number_format($purchase->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="rounded-2xl border border-amber-200 bg-white p-5">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-600"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
                                <div>
                                    <p class="text-base font-bold text-slate-900">Bayar di Tempat</p>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                        Datang ke <span class="font-semibold text-slate-800">Bank Sampah Resiku, Jl. Melati No. 12, Bandung</span>, lalu tunjukkan kode pesanan <span class="font-mono font-semibold text-slate-800">{{ $purchase->code() }}</span> ke admin dan bayar tunai sebesar
                                        <span class="font-bold text-amber-800">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</span>.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <p class="mt-4 flex items-start gap-2 text-xs text-amber-900/80">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                        Pesanan akan diproses setelah admin mengonfirmasi pembayaran. Stok produk dikurangi saat pembayaran terkonfirmasi.
                    </p>
                </div>
            </div>
        @elseif ($purchase->status->value === 'paid')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-lg text-emerald-700"><x-icon name="check-circle" class="h-5 w-5" /></span>
                    <div>
                        <p class="font-bold text-emerald-950">Pembayaran terkonfirmasi!</p>
                        <p class="mt-1 text-sm leading-relaxed text-emerald-900">
                            Pembayaran sebesar Rp {{ number_format($purchase->total_price, 0, ',', '.') }} telah dikonfirmasi admin pada {{ $purchase->processed_at?->translatedFormat('d F Y · H:i') }}.
                            Silakan ambil produk Anda di Bank Sampah Resiku, Jl. Melati No. 12, Bandung dengan menunjukkan kode pesanan <span class="font-mono font-semibold">{{ $purchase->code() }}</span>.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 sm:p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div class="flex items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-lg text-rose-700"><x-icon name="alert" class="h-5 w-5" /></span>
                        <div>
                            <p class="font-bold text-rose-950">Pesanan ditolak</p>
                            <p class="mt-1 text-sm leading-relaxed text-rose-900">
                                {{ $purchase->admin_notes ?: 'Pembayaran tidak dapat dikonfirmasi. Silakan hubungi admin Bank Sampah Resiku.' }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('rewards.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 ring-1 ring-inset ring-rose-200 hover:bg-rose-100">
                        <x-icon name="cart" class="h-4 w-4" /> Buat Pesanan Baru
                    </a>
                </div>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-base font-bold text-slate-900">Status Pesanan</h3>
            <ol class="mt-4 space-y-4">
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">1</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Pesanan dibuat</p>
                        <p class="text-xs text-slate-500">{{ $purchase->created_at->translatedFormat('d F Y · H:i') }} · Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $purchase->status->value === 'pending' ? 'bg-amber-100 text-amber-700' : ($purchase->status->value === 'paid' ? 'bg-emerald-600 text-white' : 'bg-rose-100 text-rose-700') }}">
                        @if ($purchase->status->value === 'pending') 2 @elseif ($purchase->status->value === 'paid') <x-icon name="check" class="h-3.5 w-3.5" /> @else <x-icon name="x" class="h-3.5 w-3.5" /> @endif
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            {{ $purchase->status->value === 'pending' ? 'Menunggu pembayaran & verifikasi admin' : ($purchase->status->value === 'paid' ? 'Pembayaran dikonfirmasi' : 'Pesanan ditolak') }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $purchase->status->value === 'pending' ? 'Selesaikan pembayaran sesuai instruksi di atas.' : ($purchase->processed_at?->translatedFormat('d F Y · H:i') ?? '') }}
                        </p>
                    </div>
                </li>
                @if ($purchase->status->value === 'paid')
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-lime-100 text-lime-700"><x-icon name="bag" class="h-3.5 w-3.5" /></span>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Siap diambil di Bank Sampah Resiku</p>
                            <p class="text-xs text-slate-500">Tunjukkan kode pesanan {{ $purchase->code() }} saat pengambilan.</p>
                        </div>
                    </li>
                @endif
            </ol>
        </div>
    </div>
</x-layouts.dashboard>

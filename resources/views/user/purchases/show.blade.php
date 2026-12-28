<x-layouts.dashboard title="Detail Pesanan">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('purchases.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pembelian
        </a>

        <div class="overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft">
            <div class="flex flex-col justify-between gap-4 border-b border-hairline p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 overflow-hidden rounded-2xl bg-butter"><x-upload-image :path="$purchase->reward->image" :alt="$purchase->reward->name" /></span>
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-wider text-[#A9A59A]">{{ $purchase->code() }} · {{ user_time($purchase->created_at, 'd F Y · H:i') }}</p>
                        <h2 class="mt-0.5 text-xl font-semibold text-ink">{{ $purchase->reward->name }}</h2>
                        <p class="text-sm text-muted">{{ $purchase->quantity }}x @ Rp {{ number_format($purchase->reward->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                <x-status-badge :label="$purchase->status->label()" :classes="$purchase->status->badgeClasses()" class="self-start sm:self-center" />
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Total Harga</p>
                    <p class="mt-1 text-xl font-semibold text-ink">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-muted">Jumlah {{ $purchase->quantity }} produk</p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Metode Pembayaran</p>
                    <p class="mt-1 flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-icon :name="$purchase->payment_method->icon()" class="h-4 w-4 text-forest" />
                        {{ $purchase->payment_method->label() }}
                    </p>
                    <p class="mt-0.5 text-xs text-muted">{{ $purchase->payment_method->description() }}</p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Catatan Anda</p>
                    <p class="mt-1 text-sm text-ink">{{ $purchase->notes ?: 'Tidak ada catatan.' }}</p>
                </div>
            </div>
        </div>

        @if ($purchase->status->value === 'pending')
            <div class="overflow-hidden rounded-2xl border border-hairline bg-butter shadow-soft">
                <div class="flex items-center gap-3 border-b border-hairline px-5 py-4 sm:px-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-forest-deep ring-1 ring-inset ring-hairline"><x-icon name="clock" class="h-5 w-5" /></span>
                    <div>
                        <h3 class="font-semibold text-ink">Instruksi Pembayaran</h3>
                        <p class="text-xs text-muted">Selesaikan pembayaran sebesar <span class="font-semibold">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</span> agar pesanan dapat diproses.</p>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if ($purchase->payment_method->value === 'bank_transfer')
                        <div class="rounded-2xl border border-hairline-strong bg-white p-5">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-lg text-forest-deep ring-1 ring-inset ring-hairline"><x-icon name="building-columns" class="h-5 w-5" /></span>
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Transfer Bank</p>
                                        <p class="text-base font-semibold text-ink">Bank BCA <span class="font-mono tracking-wide">1234567890</span></p>
                                        <p class="text-sm text-muted">a.n. Yayasan Resiku Peduli Lingkungan</p>
                                    </div>
                                </div>
                                <div class="rounded-xl bg-white px-4 py-3 text-center ring-1 ring-inset ring-hairline">
                                    <p class="text-xs font-medium text-muted">Nominal transfer</p>
                                    <p class="text-lg font-semibold text-forest-deep">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-muted">
                                Transfer tepat sesuai nominal dan cantumkan kode pesanan <span class="font-mono font-semibold text-ink">{{ $purchase->code() }}</span> pada berita transfer. Setelah itu, tunjukkan bukti transfer kepada admin Bank Sampah Resiku untuk konfirmasi pembayaran.
                            </p>
                        </div>
                    @elseif ($purchase->payment_method->value === 'qris')
                        <div class="flex flex-col items-center gap-5 rounded-2xl border border-hairline-strong bg-white p-5 sm:flex-row sm:items-center">
                            <div class="flex h-32 w-32 shrink-0 items-center justify-center rounded-2xl border-2 border-dashed border-hairline-strong bg-muted-pill text-6xl text-ink">
                                <x-icon name="qrcode" class="h-16 w-16" />
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-base font-semibold text-ink">Pembayaran QRIS</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">
                                    Tunjukkan halaman ini ke kasir Bank Sampah Resiku, lalu pindai kode QRIS yang tersedia di kasir dengan aplikasi pembayaran Anda.
                                </p>
                                <p class="mt-3 inline-flex rounded-xl bg-butter px-4 py-2 text-base font-semibold tabular-nums text-forest-deep ring-1 ring-inset ring-hairline">
                                    Rp {{ number_format($purchase->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="rounded-2xl border border-hairline-strong bg-white p-5">
                            <div class="flex items-start gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-lg text-forest-deep ring-1 ring-inset ring-hairline"><x-icon name="store" class="h-5 w-5" /></span>
                                <div>
                                    <p class="text-base font-semibold text-ink">Bayar di Tempat</p>
                                    <p class="mt-1 text-sm leading-relaxed text-muted">
                                        Datang ke <span class="font-semibold text-ink">{{ config('site.bank.name') }}, {{ config('site.bank.address') }}</span>, lalu tunjukkan kode pesanan <span class="font-mono font-semibold text-ink">{{ $purchase->code() }}</span> ke admin dan bayar tunai sebesar
                                        <span class="font-semibold text-forest-deep">Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</span>.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <p class="mt-4 flex items-start gap-2 text-xs text-muted">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                        Pesanan akan diproses setelah admin mengonfirmasi pembayaran. Stok produk dikurangi saat pembayaran terkonfirmasi.
                    </p>
                </div>
            </div>
        @elseif ($purchase->status->value === 'paid')
            <div class="rounded-2xl border border-hairline-strong bg-butter p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-butter text-lg text-forest"><x-icon name="check-circle" class="h-5 w-5" /></span>
                    <div>
                        <p class="font-semibold text-ink">Pembayaran terkonfirmasi!</p>
                        <p class="mt-1 text-sm leading-relaxed text-forest-deep">
                            Pembayaran sebesar Rp {{ number_format($purchase->total_price, 0, ',', '.') }} telah dikonfirmasi oleh {{ $purchase->processor?->name ?? 'Admin' }} pada {{ user_time($purchase->processed_at, 'd F Y · H:i') }}.
                            Silakan ambil produk Anda di {{ config('site.bank.name') }}, {{ config('site.bank.address') }} dengan menunjukkan kode pesanan <span class="font-mono font-semibold">{{ $purchase->code() }}</span>.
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
                            <p class="font-semibold text-rose-950">Pesanan ditolak</p>
                            <p class="mt-1 text-sm leading-relaxed text-rose-900">
                                {{ $purchase->admin_notes ?: 'Pembayaran tidak dapat dikonfirmasi. Silakan hubungi admin Bank Sampah Resiku.' }}
                            </p>
                            @if ($purchase->processor)
                                <p class="mt-1.5 text-xs text-rose-800/80">Ditolak oleh {{ $purchase->processor->name }} · {{ user_time($purchase->processed_at, 'd F Y · H:i') }}</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('rewards.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 ring-1 ring-inset ring-rose-200 hover:bg-rose-100">
                        <x-icon name="cart" class="h-4 w-4" /> Buat Pesanan Baru
                    </a>
                </div>
            </div>
        @endif

        <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            <h3 class="text-base font-semibold text-ink">Status Pesanan</h3>
            <ol class="mt-4 space-y-4">
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-forest text-xs font-semibold text-white">1</span>
                    <div>
                        <p class="text-sm font-semibold text-ink">Pesanan dibuat</p>
                        <p class="text-xs text-muted">{{ user_time($purchase->created_at, 'd F Y · H:i') }} · Rp {{ number_format($purchase->total_price, 0, ',', '.') }}</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $purchase->status->value === 'pending' ? 'bg-butter text-forest' : ($purchase->status->value === 'paid' ? 'bg-forest text-white' : 'bg-rose-100 text-rose-700') }}">
                        @if ($purchase->status->value === 'pending') 2 @elseif ($purchase->status->value === 'paid') <x-icon name="check" class="h-3.5 w-3.5" /> @else <x-icon name="x" class="h-3.5 w-3.5" /> @endif
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">
                            {{ $purchase->status->value === 'pending' ? 'Menunggu pembayaran & verifikasi admin' : ($purchase->status->value === 'paid' ? 'Pembayaran dikonfirmasi' : 'Pesanan ditolak') }}
                        </p>
                        <p class="text-xs text-muted">
                            @if ($purchase->status->value === 'pending')
                                Selesaikan pembayaran sesuai instruksi di atas.
                            @else
                                {{ user_time($purchase->processed_at, 'd F Y · H:i') }} · oleh {{ $purchase->processor?->name ?? 'Admin' }}
                            @endif
                        </p>
                    </div>
                </li>
                @if ($purchase->status->value === 'paid')
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-butter text-forest-deep"><x-icon name="bag" class="h-3.5 w-3.5" /></span>
                        <div>
                            <p class="text-sm font-semibold text-ink">Siap diambil di Bank Sampah Resiku</p>
                            <p class="text-xs text-muted">Tunjukkan kode pesanan {{ $purchase->code() }} saat pengambilan.</p>
                        </div>
                    </li>
                @endif
            </ol>
        </div>
    </div>
</x-layouts.dashboard>

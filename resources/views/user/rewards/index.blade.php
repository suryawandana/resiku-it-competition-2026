<x-layouts.dashboard title="Katalog Hadiah">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:p-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Katalog Produk Olahan Sampah</h2>
                <p class="mt-1 text-sm text-slate-500">Tukarkan poin Anda atau beli langsung dengan uang untuk mendapatkan furnitur dan produk daur ulang karya komunitas.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3 rounded-2xl bg-emerald-50 px-5 py-3 ring-1 ring-inset ring-emerald-600/10">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-lg text-emerald-600 ring-1 ring-inset ring-emerald-600/10"><x-icon name="coins" class="h-5 w-5" /></span>
                <div>
                    <p class="whitespace-nowrap text-xs font-medium uppercase tracking-wider text-emerald-700/70">Saldo Poin Anda</p>
                    <p class="whitespace-nowrap text-xl font-bold text-emerald-800">{{ number_format($userPoints, 0, ',', '.') }} poin</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <x-form-errors />
        @endif

        @if ($rewards->isEmpty())
            <x-empty-state icon="fa-solid fa-gift" title="Belum ada hadiah tersedia" description="Admin sedang menyiapkan katalog hadiah daur ulang. Silakan kembali lagi nanti." />
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($rewards as $reward)
                    @php
                        $canAfford = $userPoints >= $reward->points_cost;
                        $inStock = $reward->stock > 0;
                    @endphp
                    <div class="flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-emerald-900/5">
                        <div class="relative flex h-36 items-center justify-center bg-gradient-to-br from-emerald-50 via-lime-50 to-teal-50 text-5xl text-emerald-600">
                            <i class="{{ $reward->icon }}" aria-hidden="true"></i>
                            <span class="absolute left-4 top-4 rounded-full bg-white/80 px-2.5 py-1 text-xs font-semibold text-emerald-700 shadow-sm ring-1 ring-inset ring-emerald-600/10">{{ $reward->category }}</span>
                            @if (! $inStock)
                                <span class="absolute right-4 top-4 rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">Stok Habis</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-bold text-slate-900">{{ $reward->name }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $reward->description }}</p>

                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <div class="rounded-xl bg-emerald-50 px-3 py-2 ring-1 ring-inset ring-emerald-600/10">
                                    <p class="text-[11px] font-medium text-emerald-700/70">Tukar Poin</p>
                                    <p class="mt-0.5 text-sm font-bold text-emerald-800">{{ number_format($reward->points_cost, 0, ',', '.') }} poin</p>
                                </div>
                                <div class="rounded-xl bg-amber-50 px-3 py-2 ring-1 ring-inset ring-amber-600/10">
                                    <p class="text-[11px] font-medium text-amber-700/70">Beli dengan Uang</p>
                                    <p class="mt-0.5 text-sm font-bold text-amber-800">Rp {{ number_format($reward->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="mt-2 text-xs font-medium text-slate-500">Stok tersedia: {{ $reward->stock }}</p>

                            <div class="mt-3 space-y-2">
                                @if (! $inStock)
                                    <button type="button" disabled class="w-full cursor-not-allowed rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-400">
                                        Stok Habis
                                    </button>
                                @else
                                    @if (! $canAfford)
                                        <button type="button" disabled class="w-full cursor-not-allowed rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-500">
                                            Poin Belum Cukup (−{{ number_format($reward->points_cost - $userPoints, 0, ',', '.') }})
                                        </button>
                                    @else
                                        <button type="button"
                                                class="js-redeem inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700"
                                                data-reward-id="{{ $reward->id }}"
                                                data-reward-name="{{ $reward->name }}"
                                                data-reward-icon="{{ $reward->icon }}"
                                                data-reward-description="{{ $reward->description }}"
                                                data-reward-cost="{{ $reward->points_cost }}"
                                                data-reward-stock="{{ $reward->stock }}">
                                            <x-icon name="swap" class="h-4 w-4" /> Tukar dengan Poin
                                        </button>
                                    @endif

                                    <button type="button"
                                            class="js-buy inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50"
                                            data-reward-id="{{ $reward->id }}"
                                            data-reward-name="{{ $reward->name }}"
                                            data-reward-icon="{{ $reward->icon }}"
                                            data-reward-description="{{ $reward->description }}"
                                            data-reward-price="{{ $reward->price }}"
                                            data-reward-stock="{{ $reward->stock }}">
                                        <x-icon name="cart" class="h-4 w-4" /> Beli dengan Uang
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$rewards" />
        @endif

        <div class="rounded-2xl border border-slate-200/70 bg-slate-50 p-5 text-sm text-slate-600">
            <p class="font-semibold text-slate-800">Cara penukaran poin &amp; pembelian</p>
            <ol class="mt-2 list-inside list-decimal space-y-1">
                <li><span class="font-medium text-slate-700">Tukar dengan poin:</span> ajukan penukaran, poin langsung dipotong, lalu admin memeriksa stok. Jika ditolak, poin dikembalikan otomatis.</li>
                <li><span class="font-medium text-slate-700">Beli dengan uang:</span> buat pesanan, selesaikan pembayaran (transfer bank, QRIS, atau tunai di tempat), lalu admin mengonfirmasi pembayaran.</li>
                <li>Ambil produk di Bank Sampah Resiku setelah penukaran disetujui atau pembayaran dikonfirmasi.</li>
            </ol>
        </div>
    </div>

    {{-- Redeem modal --}}
    <div id="redeem-modal" data-user-points="{{ $userPoints }}" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-redeem></div>
        <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><i id="redeem-icon" class="fa-solid fa-gift text-2xl" aria-hidden="true"></i></span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Konfirmasi Penukaran</p>
                        <h3 id="redeem-name" class="text-lg font-bold text-slate-900">Nama Hadiah</h3>
                    </div>
                </div>
                <button type="button" data-close-redeem class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <p id="redeem-description" class="mt-4 text-sm leading-relaxed text-slate-600"></p>

            <form method="POST" action="{{ route('redemptions.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="reward_id" id="redeem-reward-id" value="{{ old('reward_id') }}">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="redeem-quantity" class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah</label>
                        <input id="redeem-quantity" name="quantity" type="number" min="1" max="10" value="{{ old('quantity', 1) }}" required
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                    </div>
                    <div class="rounded-xl bg-emerald-50 px-4 py-2.5 ring-1 ring-inset ring-emerald-600/10">
                        <p class="text-xs font-medium text-emerald-700/70">Total poin</p>
                        <p id="redeem-total" class="mt-0.5 text-base font-bold text-emerald-800">0 poin</p>
                    </div>
                </div>

                <div>
                    <label for="redeem-notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="redeem-notes" name="notes" rows="2" placeholder="Contoh: akan diambil Sabtu pagi"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span id="redeem-stock"></span>
                    <span>Saldo Anda: <span id="redeem-user-points" class="font-semibold text-slate-700">{{ number_format($userPoints, 0, ',', '.') }} poin</span></span>
                </div>

                <p id="redeem-warning" class="hidden rounded-xl bg-rose-50 p-3 text-sm font-medium text-rose-700">
                    Poin Anda tidak mencukupi untuk jumlah ini. Kurangi jumlah atau pilih hadiah lain.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-close-redeem class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" id="redeem-submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700">
                        <x-icon name="check" class="h-4 w-4" /> Konfirmasi Penukaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Buy with money modal --}}
    <div id="buy-modal" class="fixed inset-0 z-[75] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-buy></div>
        <div class="relative max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i id="buy-icon" class="fa-solid fa-gift text-2xl" aria-hidden="true"></i></span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Konfirmasi Pembelian</p>
                        <h3 id="buy-name" class="text-lg font-bold text-slate-900">Nama Produk</h3>
                    </div>
                </div>
                <button type="button" data-close-buy class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <p id="buy-description" class="mt-4 text-sm leading-relaxed text-slate-600"></p>

            <form method="POST" action="{{ route('purchases.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="reward_id" id="buy-reward-id">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="buy-quantity" class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah</label>
                        <input id="buy-quantity" name="quantity" type="number" min="1" max="10" value="1" required
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20">
                    </div>
                    <div class="rounded-xl bg-amber-50 px-4 py-2.5 ring-1 ring-inset ring-amber-600/10">
                        <p class="text-xs font-medium text-amber-700/70">Total harga</p>
                        <p id="buy-total" class="mt-0.5 text-base font-bold text-amber-800">Rp 0</p>
                    </div>
                </div>

                <div>
                    <p class="mb-2 block text-sm font-semibold text-slate-700">Metode Pembayaran</p>
                    <div class="space-y-2">
                        @foreach (\App\Enums\PaymentMethod::cases() as $method)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-3 transition hover:border-amber-300 has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50/60 has-[:checked]:ring-2 has-[:checked]:ring-amber-500/20">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" class="mt-1 h-4 w-4 border-slate-300 text-amber-600 focus:ring-amber-500" @checked($loop->first)>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <i class="{{ $method->icon() }}" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-semibold text-slate-900">{{ $method->label() }}</span>
                                    <span class="block text-xs text-slate-500">{{ $method->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="buy-notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                    <textarea id="buy-notes" name="notes" rows="2" placeholder="Contoh: akan diambil Sabtu sore"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20"></textarea>
                </div>

                <p id="buy-stock" class="text-xs text-slate-500"></p>

                <p id="buy-warning" class="hidden rounded-xl bg-rose-50 p-3 text-sm font-medium text-rose-700">
                    Jumlah melebihi stok yang tersedia. Kurangi jumlah pesanan Anda.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-close-buy class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" id="buy-submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-amber-500/20 hover:bg-amber-600">
                        <x-icon name="cart" class="h-4 w-4" /> Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

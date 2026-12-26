<x-layouts.dashboard title="Katalog Hadiah">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:flex-row sm:items-center sm:p-6">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Katalog Produk Olahan Sampah</h2>
                <p class="mt-1 text-sm text-muted">Tukarkan poin Anda atau beli langsung dengan uang untuk mendapatkan furnitur dan produk daur ulang karya komunitas.</p>
            </div>
            <div class="flex shrink-0 items-center gap-3 rounded-2xl bg-butter px-5 py-3 ring-1 ring-inset ring-hairline-strong/70">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-lg text-forest-deep ring-1 ring-inset ring-hairline"><x-icon name="coins" class="h-5 w-5" /></span>
                <div>
                    <p class="whitespace-nowrap text-xs font-medium uppercase tracking-wider text-muted">Saldo Poin Anda</p>
                    <p class="whitespace-nowrap text-xl font-semibold text-forest-deep">{{ number_format($userPoints, 0, ',', '.') }} poin</p>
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
                    <div class="flex flex-col overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-float">
                        <div class="relative h-44 w-full overflow-hidden bg-muted-pill">
                            <x-upload-image :path="$reward->image" :alt="$reward->name" />
                            <span class="absolute left-4 top-4 rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-forest shadow-sm ring-1 ring-inset ring-hairline-strong/70">{{ $reward->category }}</span>
                            @if (! $inStock)
                                <span class="absolute right-4 top-4 rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-700">Stok Habis</span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-semibold text-ink">{{ $reward->name }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-muted">{{ $reward->description }}</p>

                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <div class="rounded-xl bg-muted-pill px-3 py-2 ring-1 ring-inset ring-hairline">
                                    <p class="text-[11px] font-medium text-muted">Tukar Poin</p>
                                    <p class="mt-0.5 text-sm font-semibold text-forest-deep">{{ number_format($reward->points_cost, 0, ',', '.') }} poin</p>
                                </div>
                                <div class="rounded-xl bg-butter px-3 py-2 ring-1 ring-inset ring-hairline-strong/70">
                                    <p class="text-[11px] font-medium text-muted">Beli dengan Uang</p>
                                    <p class="mt-0.5 text-sm font-semibold text-forest-deep">Rp {{ number_format($reward->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="mt-2 text-xs font-medium text-muted">Stok tersedia: {{ $reward->stock }}</p>

                            <div class="mt-3 space-y-2">
                                @if (! $inStock)
                                    <button type="button" disabled class="w-full cursor-not-allowed rounded-full bg-muted-pill px-4 py-2.5 text-sm font-semibold text-[#A9A59A]">
                                        Stok Habis
                                    </button>
                                @else
                                    @if (! $canAfford)
                                        <button type="button" disabled class="w-full cursor-not-allowed rounded-full bg-muted-pill px-4 py-2.5 text-sm font-semibold text-muted">
                                            Poin Belum Cukup (−{{ number_format($reward->points_cost - $userPoints, 0, ',', '.') }})
                                        </button>
                                    @else
                                        <button type="button"
                                                class="js-redeem inline-flex w-full items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep"
                                                data-reward-id="{{ $reward->id }}"
                                                data-reward-name="{{ $reward->name }}"
                                                data-reward-image="{{ $reward->image ? asset('uploads/'.$reward->image) : '' }}"
                                                data-reward-description="{{ $reward->description }}"
                                                data-reward-cost="{{ $reward->points_cost }}"
                                                data-reward-stock="{{ $reward->stock }}">
                                            <x-icon name="swap" class="h-4 w-4" /> Tukar dengan Poin
                                        </button>
                                    @endif

                                    <button type="button"
                                            class="js-buy inline-flex w-full items-center justify-center gap-2 rounded-full border border-hairline-strong bg-white px-4 py-2.5 text-sm font-semibold text-forest shadow-sm transition hover:bg-muted-pill"
                                            data-reward-id="{{ $reward->id }}"
                                            data-reward-name="{{ $reward->name }}"
                                            data-reward-image="{{ $reward->image ? asset('uploads/'.$reward->image) : '' }}"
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

        <div class="rounded-2xl border border-hairline bg-muted-pill p-5 text-sm text-muted">
            <p class="font-semibold text-ink">Cara penukaran poin &amp; pembelian</p>
            <ol class="mt-2 list-inside list-decimal space-y-1">
                <li><span class="font-medium text-ink">Tukar dengan poin:</span> ajukan penukaran, poin langsung dipotong, lalu admin memeriksa stok. Jika ditolak, poin dikembalikan otomatis.</li>
                <li><span class="font-medium text-ink">Beli dengan uang:</span> buat pesanan, selesaikan pembayaran (transfer bank, QRIS, atau tunai di tempat), lalu admin mengonfirmasi pembayaran.</li>
                <li>Ambil produk di Bank Sampah Resiku setelah penukaran disetujui atau pembayaran dikonfirmasi.</li>
            </ol>
        </div>
    </div>

    {{-- Redeem modal --}}
    <div id="redeem-modal" data-user-points="{{ $userPoints }}" class="fixed inset-0 z-[70] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-ink/50" data-close-redeem></div>
        <div class="relative w-full max-w-md rounded-3xl border border-hairline bg-white p-6 shadow-float">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-butter text-forest-deep">
                        <img id="redeem-image" alt="" class="hidden h-full w-full object-cover">
                        <i id="redeem-icon" class="fa-solid fa-image text-xl" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-forest">Konfirmasi Penukaran</p>
                        <h3 id="redeem-name" class="text-lg font-semibold text-ink">Nama Hadiah</h3>
                    </div>
                </div>
                <button type="button" data-close-redeem class="rounded-full p-1.5 text-[#A9A59A] hover:bg-muted-pill hover:text-ink">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <p id="redeem-description" class="mt-4 text-sm leading-relaxed text-muted"></p>

            <form method="POST" action="{{ route('redemptions.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="reward_id" id="redeem-reward-id" value="{{ old('reward_id') }}">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="redeem-quantity" class="mb-1.5 block text-sm font-semibold text-ink">Jumlah</label>
                        <input id="redeem-quantity" name="quantity" type="number" min="1" max="10" value="{{ old('quantity', 1) }}" required
                               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    </div>
                    <div class="rounded-xl bg-butter px-4 py-2.5 ring-1 ring-inset ring-hairline-strong/70">
                        <p class="text-xs font-medium text-muted">Total poin</p>
                        <p id="redeem-total" class="mt-0.5 text-base font-semibold text-forest-deep">0 poin</p>
                    </div>
                </div>

                <div>
                    <label for="redeem-notes" class="mb-1.5 block text-sm font-semibold text-ink">Catatan <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
                    <textarea id="redeem-notes" name="notes" rows="2" placeholder="Contoh: akan diambil Sabtu pagi"
                              class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center justify-between text-xs text-muted">
                    <span id="redeem-stock"></span>
                    <span>Saldo Anda: <span id="redeem-user-points" class="font-semibold text-ink">{{ number_format($userPoints, 0, ',', '.') }} poin</span></span>
                </div>

                <p id="redeem-warning" class="hidden rounded-xl bg-rose-50 p-3 text-sm font-medium text-rose-700">
                    Poin Anda tidak mencukupi untuk jumlah ini. Kurangi jumlah atau pilih hadiah lain.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-close-redeem class="inline-flex items-center justify-center rounded-full border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">
                        Batal
                    </button>
                    <button type="submit" id="redeem-submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep">
                        <x-icon name="check" class="h-4 w-4" /> Konfirmasi Penukaran
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Buy with money modal --}}
    <div id="buy-modal" class="fixed inset-0 z-[75] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-ink/50" data-close-buy></div>
        <div class="relative max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-3xl border border-hairline bg-white p-6 shadow-float">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-butter text-forest-deep">
                        <img id="buy-image" alt="" class="hidden h-full w-full object-cover">
                        <i id="buy-icon" class="fa-solid fa-image text-xl" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-forest">Konfirmasi Pembelian</p>
                        <h3 id="buy-name" class="text-lg font-semibold text-ink">Nama Produk</h3>
                    </div>
                </div>
                <button type="button" data-close-buy class="rounded-full p-1.5 text-[#A9A59A] hover:bg-muted-pill hover:text-ink">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <p id="buy-description" class="mt-4 text-sm leading-relaxed text-muted"></p>

            <form method="POST" action="{{ route('purchases.store') }}" class="mt-5 space-y-4">
                @csrf
                <input type="hidden" name="reward_id" id="buy-reward-id">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="buy-quantity" class="mb-1.5 block text-sm font-semibold text-ink">Jumlah</label>
                        <input id="buy-quantity" name="quantity" type="number" min="1" max="10" value="1" required
                               class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                    </div>
                    <div class="rounded-xl bg-butter px-4 py-2.5 ring-1 ring-inset ring-hairline-strong/70">
                        <p class="text-xs font-medium text-muted">Total harga</p>
                        <p id="buy-total" class="mt-0.5 text-base font-semibold text-forest-deep">Rp 0</p>
                    </div>
                </div>

                <div>
                    <p class="mb-2 block text-sm font-semibold text-ink">Metode Pembayaran</p>
                    <div class="space-y-2">
                        @foreach (\App\Enums\PaymentMethod::cases() as $method)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-hairline p-3 transition hover:border-forest/30 has-[:checked]:border-forest has-[:checked]:bg-butter has-[:checked]:ring-2 has-[:checked]:ring-forest/15">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" class="mt-1 h-4 w-4 accent-forest border-hairline-strong text-forest focus:ring-forest" @checked($loop->first)>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-butter text-forest">
                                    <i class="{{ $method->icon() }}" aria-hidden="true"></i>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-semibold text-ink">{{ $method->label() }}</span>
                                    <span class="block text-xs text-muted">{{ $method->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="buy-notes" class="mb-1.5 block text-sm font-semibold text-ink">Catatan <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
                    <textarea id="buy-notes" name="notes" rows="2" placeholder="Contoh: akan diambil Sabtu sore"
                              class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none placeholder:text-[#A9A59A] focus:border-forest focus:ring-2 focus:ring-forest/15"></textarea>
                </div>

                <p id="buy-stock" class="text-xs text-muted"></p>

                <p id="buy-warning" class="hidden rounded-xl bg-rose-50 p-3 text-sm font-medium text-rose-700">
                    Jumlah melebihi stok yang tersedia. Kurangi jumlah pesanan Anda.
                </p>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" data-close-buy class="inline-flex items-center justify-center rounded-full border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink hover:bg-muted-pill">
                        Batal
                    </button>
                    <button type="submit" id="buy-submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep">
                        <x-icon name="cart" class="h-4 w-4" /> Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>

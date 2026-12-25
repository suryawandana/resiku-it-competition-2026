<x-layouts.dashboard title="Verifikasi Setoran">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('admin.deposits.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar setoran
        </a>

        @if ($errors->any())
            <x-form-errors />
        @endif

        <div class="grid gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-3">
                <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                    <div class="flex flex-col justify-between gap-4 border-b border-hairline p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-butter text-3xl"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#A9A59A]">Setoran #{{ str_pad((string) $deposit->id, 4, '0', STR_PAD_LEFT) }}</p>
                                <h2 class="mt-0.5 text-xl font-semibold text-ink">{{ $deposit->wasteCategory->name }}</h2>
                                <p class="text-sm text-muted">Diajukan {{ $deposit->created_at->translatedFormat('d F Y · H:i') }}</p>
                            </div>
                        </div>
                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" class="self-start sm:self-center" />
                    </div>

                    <dl class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div class="rounded-xl bg-muted-pill p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Pengguna</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ $deposit->user->name }}</dd>
                            <dd class="text-xs text-muted">{{ $deposit->user->email }}</dd>
                            @if ($deposit->user->phone)
                                <dd class="text-xs text-muted">{{ $deposit->user->phone }}</dd>
                            @endif
                        </div>
                        <div class="rounded-xl bg-muted-pill p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Berat Diajukan</dt>
                            <dd class="mt-1 text-sm font-semibold text-ink">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</dd>
                            <dd class="text-xs text-muted">{{ number_format($deposit->wasteCategory->points_per_unit, 0, ',', '.') }} poin / {{ $deposit->wasteCategory->unit }}</dd>
                        </div>
                        <div class="rounded-xl bg-muted-pill p-4 sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Catatan Pengguna</dt>
                            <dd class="mt-1 text-sm text-ink">{{ $deposit->notes ?: 'Tidak ada catatan.' }}</dd>
                        </div>
                        @if ($deposit->reviewed_at)
                            <div class="rounded-xl bg-muted-pill p-4 sm:col-span-2">
                                <dt class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Hasil Verifikasi</dt>
                                <dd class="mt-1 text-sm text-ink">
                                    Diproses oleh {{ $deposit->reviewer?->name ?? 'Sistem' }} pada {{ $deposit->reviewed_at->translatedFormat('d F Y · H:i') }}.
                                    @if ($deposit->status->value === 'approved')
                                        Poin diberikan: <span class="font-semibold text-forest">+{{ number_format($deposit->points_awarded, 0, ',', '.') }} poin</span>.
                                    @endif
                                </dd>
                                @if ($deposit->admin_notes)
                                    <dd class="mt-2 text-sm text-muted">Catatan admin: {{ $deposit->admin_notes }}</dd>
                                @endif
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-2">
                @if ($deposit->status->value === 'pending')
                    <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                        <h3 class="text-base font-semibold text-ink">Tindakan Verifikasi</h3>
                        <p class="mt-1 text-sm text-muted">Masukkan berat aktual hasil timbangan. Poin dihitung otomatis.</p>

                        <form method="POST" action="{{ route('admin.deposits.approve', $deposit) }}" class="mt-5 space-y-4">
                            @csrf
                            <div>
                                <label for="weight" class="mb-1.5 block text-sm font-semibold text-ink">Berat aktual ({{ $deposit->wasteCategory->unit }})</label>
                                <input id="weight" name="weight" type="number" step="0.01" min="0.01" max="10000" value="{{ old('weight', $deposit->weight) }}" required
                                       class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">
                                @error('weight') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                                <p class="mt-1.5 text-xs text-muted">Estimasi poin: {{ number_format((int) floor((float) old('weight', $deposit->weight) * $deposit->wasteCategory->points_per_unit), 0, ',', '.') }} poin</p>
                            </div>
                            <div>
                                <label for="admin_notes" class="mb-1.5 block text-sm font-semibold text-ink">Catatan admin <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
                                <textarea id="admin_notes" name="admin_notes" rows="2" placeholder="Contoh: sampah sudah dipilah dengan baik"
                                          class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/15">{{ old('admin_notes') }}</textarea>
                            </div>
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep">
                                <x-icon name="check-circle" class="h-4 w-4" /> Setujui &amp; Berikan Poin
                            </button>
                        </form>

                        <div class="my-5 flex items-center gap-3 text-xs font-medium uppercase tracking-wider text-[#A9A59A]">
                            <span class="h-px flex-1 bg-hairline"></span> atau <span class="h-px flex-1 bg-hairline"></span>
                        </div>

                        <form method="POST" action="{{ route('admin.deposits.reject', $deposit) }}" data-confirm="Tolak setoran sampah ini?" data-confirm-title="Tolak Setoran" data-confirm-action="Ya, Tolak" data-confirm-tone="danger">
                            @csrf
                            <div>
                                <label for="reject_notes" class="mb-1.5 block text-sm font-semibold text-ink">Alasan penolakan <span class="font-normal text-[#A9A59A]">(opsional)</span></label>
                                <textarea id="reject_notes" name="admin_notes" rows="2" placeholder="Contoh: sampah bercampur dengan sampah organik"
                                          class="w-full rounded-xl border border-hairline-strong bg-white px-4 py-2.5 text-sm text-ink shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                            </div>
                            <button type="submit" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                                <x-icon name="x" class="h-4 w-4" /> Tolak Setoran
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-2xl border border-hairline bg-white p-5 text-sm text-muted shadow-soft sm:p-6">
                        <p class="font-semibold text-ink">Setoran sudah diproses</p>
                        <p class="mt-1">Status akhir: {{ $deposit->status->label() }}.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>

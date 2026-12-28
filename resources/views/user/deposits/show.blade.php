<x-layouts.dashboard title="Detail Setoran">
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('deposits.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke riwayat setoran
        </a>

        <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
            <div class="flex flex-col justify-between gap-4 border-b border-hairline p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-butter text-3xl"><x-icon :name="$deposit->wasteCategory->icon" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#A9A59A]">Setoran #{{ str_pad((string) $deposit->id, 4, '0', STR_PAD_LEFT) }}</p>
                        <h2 class="mt-0.5 text-xl font-semibold text-ink">{{ $deposit->wasteCategory->name }}</h2>
                        <p class="text-sm text-muted">Diajukan {{ user_time($deposit->created_at, 'd F Y · H:i') }}</p>
                    </div>
                </div>
                <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" class="self-start sm:self-center" />
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Berat</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</p>
                    <p class="mt-0.5 text-xs text-muted">{{ $deposit->status->value === 'pending' ? 'Perkiraan awal' : 'Hasil timbangan admin' }}</p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Poin</p>
                    <p class="mt-1 text-lg font-semibold {{ $deposit->points_awarded > 0 ? 'text-forest' : 'text-ink' }}">
                        {{ $deposit->points_awarded > 0 ? '+'.number_format($deposit->points_awarded, 0, ',', '.') : '—' }}
                    </p>
                    <p class="mt-0.5 text-xs text-muted">{{ number_format($deposit->wasteCategory->points_per_unit, 0, ',', '.') }} poin / {{ $deposit->wasteCategory->unit }}</p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Diverifikasi</p>
                    <p class="mt-1 text-lg font-semibold text-ink">{{ $deposit->reviewed_at ? user_time($deposit->reviewed_at, 'd M Y') : '—' }}</p>
                    <p class="mt-0.5 text-xs text-muted">{{ $deposit->reviewer ? 'oleh '.$deposit->reviewer->name : 'Belum diverifikasi' }}</p>
                </div>
            </div>

            <div class="space-y-4 border-t border-hairline p-5 sm:p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#A9A59A]">Catatan Anda</p>
                    <p class="mt-1 text-sm text-ink">{{ $deposit->notes ?: 'Tidak ada catatan.' }}</p>
                </div>
                @if ($deposit->admin_notes)
                    <div class="rounded-xl {{ $deposit->status->value === 'rejected' ? 'bg-rose-50 text-rose-800' : 'bg-butter text-forest-deep' }} p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider opacity-70">Catatan Admin</p>
                        <p class="mt-1 text-sm">{{ $deposit->admin_notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            <h3 class="text-base font-semibold text-ink">Status Pengajuan</h3>
            <ol class="mt-4 space-y-4">
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-forest text-xs font-semibold text-white">1</span>
                    <div>
                        <p class="text-sm font-semibold text-ink">Pengajuan dikirim</p>
                        <p class="text-xs text-muted">{{ user_time($deposit->created_at, 'd F Y · H:i') }}</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-semibold {{ $deposit->status->value === 'pending' ? 'bg-butter text-forest' : 'bg-forest text-white' }}">
                        @if ($deposit->status->value === 'pending') 2 @else <x-icon name="check" class="h-3.5 w-3.5" /> @endif
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">
                            {{ $deposit->status->value === 'pending' ? 'Menunggu verifikasi admin' : ($deposit->status->value === 'approved' ? 'Setoran disetujui & poin diberikan' : 'Setoran ditolak') }}
                        </p>
                        <p class="text-xs text-muted">
                            @if ($deposit->status->value === 'pending')
                                Bawa sampah Anda ke bank sampah untuk ditimbang.
                            @else
                                {{ $deposit->status->value === 'approved' ? 'Disetujui' : 'Ditolak' }} oleh {{ $deposit->reviewer?->name ?? 'Admin' }} · {{ user_time($deposit->reviewed_at, 'd F Y · H:i') }}
                            @endif
                        </p>
                    </div>
                </li>
                @if ($deposit->status->value === 'approved')
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-butter text-forest-deep"><x-icon name="coins" class="h-3.5 w-3.5" /></span>
                        <div>
                            <p class="text-sm font-semibold text-ink">+{{ number_format($deposit->points_awarded, 0, ',', '.') }} poin masuk ke saldo Anda</p>
                            <p class="text-xs text-muted">Poin dapat ditukarkan di katalog hadiah.</p>
                        </div>
                    </li>
                @endif
            </ol>
        </div>
    </div>
</x-layouts.dashboard>

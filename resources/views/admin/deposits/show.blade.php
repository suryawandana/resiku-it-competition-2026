<x-layouts.dashboard title="Verifikasi Setoran">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('admin.deposits.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar setoran
        </a>

        @if ($errors->any())
            <x-form-errors />
        @endif

        <div class="grid gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-3">
                <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-3xl"><i class="{{ $deposit->wasteCategory->icon }}" aria-hidden="true"></i></span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Setoran #{{ str_pad((string) $deposit->id, 4, '0', STR_PAD_LEFT) }}</p>
                                <h2 class="mt-0.5 text-xl font-bold text-slate-900">{{ $deposit->wasteCategory->name }}</h2>
                                <p class="text-sm text-slate-500">Diajukan {{ $deposit->created_at->translatedFormat('d F Y · H:i') }}</p>
                            </div>
                        </div>
                        <x-status-badge :label="$deposit->status->label()" :classes="$deposit->status->badgeClasses()" class="self-start sm:self-center" />
                    </div>

                    <dl class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Pengguna</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $deposit->user->name }}</dd>
                            <dd class="text-xs text-slate-500">{{ $deposit->user->email }}</dd>
                            @if ($deposit->user->phone)
                                <dd class="text-xs text-slate-500">{{ $deposit->user->phone }}</dd>
                            @endif
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Berat Diajukan</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ number_format((float) $deposit->weight, 2, ',', '.') }} {{ $deposit->wasteCategory->unit }}</dd>
                            <dd class="text-xs text-slate-500">{{ number_format($deposit->wasteCategory->points_per_unit, 0, ',', '.') }} poin / {{ $deposit->wasteCategory->unit }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2">
                            <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Catatan Pengguna</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $deposit->notes ?: 'Tidak ada catatan.' }}</dd>
                        </div>
                        @if ($deposit->reviewed_at)
                            <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2">
                                <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Hasil Verifikasi</dt>
                                <dd class="mt-1 text-sm text-slate-700">
                                    Diproses oleh {{ $deposit->reviewer?->name ?? 'Sistem' }} pada {{ $deposit->reviewed_at->translatedFormat('d F Y · H:i') }}.
                                    @if ($deposit->status->value === 'approved')
                                        Poin diberikan: <span class="font-bold text-emerald-700">+{{ number_format($deposit->points_awarded, 0, ',', '.') }} poin</span>.
                                    @endif
                                </dd>
                                @if ($deposit->admin_notes)
                                    <dd class="mt-2 text-sm text-slate-600">Catatan admin: {{ $deposit->admin_notes }}</dd>
                                @endif
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-2">
                @if ($deposit->status->value === 'pending')
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
                        <h3 class="text-base font-bold text-slate-900">Tindakan Verifikasi</h3>
                        <p class="mt-1 text-sm text-slate-500">Masukkan berat aktual hasil timbangan. Poin dihitung otomatis.</p>

                        <form method="POST" action="{{ route('admin.deposits.approve', $deposit) }}" class="mt-5 space-y-4">
                            @csrf
                            <div>
                                <label for="weight" class="mb-1.5 block text-sm font-semibold text-slate-700">Berat aktual ({{ $deposit->wasteCategory->unit }})</label>
                                <input id="weight" name="weight" type="number" step="0.01" min="0.01" max="10000" value="{{ old('weight', $deposit->weight) }}" required
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">
                                @error('weight') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                                <p class="mt-1.5 text-xs text-slate-500">Estimasi poin: {{ number_format((int) floor((float) old('weight', $deposit->weight) * $deposit->wasteCategory->points_per_unit), 0, ',', '.') }} poin</p>
                            </div>
                            <div>
                                <label for="admin_notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan admin <span class="font-normal text-slate-400">(opsional)</span></label>
                                <textarea id="admin_notes" name="admin_notes" rows="2" placeholder="Contoh: sampah sudah dipilah dengan baik"
                                          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">{{ old('admin_notes') }}</textarea>
                            </div>
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700">
                                <x-icon name="check-circle" class="h-4 w-4" /> Setujui &amp; Berikan Poin
                            </button>
                        </form>

                        <div class="my-5 flex items-center gap-3 text-xs font-medium uppercase tracking-wider text-slate-400">
                            <span class="h-px flex-1 bg-slate-200"></span> atau <span class="h-px flex-1 bg-slate-200"></span>
                        </div>

                        <form method="POST" action="{{ route('admin.deposits.reject', $deposit) }}" data-confirm="Tolak setoran sampah ini?" data-confirm-title="Tolak Setoran" data-confirm-action="Ya, Tolak" data-confirm-tone="danger">
                            @csrf
                            <div>
                                <label for="reject_notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Alasan penolakan <span class="font-normal text-slate-400">(opsional)</span></label>
                                <textarea id="reject_notes" name="admin_notes" rows="2" placeholder="Contoh: sampah bercampur dengan sampah organik"
                                          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20"></textarea>
                            </div>
                            <button type="submit" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-100">
                                <x-icon name="x" class="h-4 w-4" /> Tolak Setoran
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 text-sm text-slate-600 shadow-sm sm:p-6">
                        <p class="font-semibold text-slate-900">Setoran sudah diproses</p>
                        <p class="mt-1">Status akhir: {{ $deposit->status->label() }}.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>

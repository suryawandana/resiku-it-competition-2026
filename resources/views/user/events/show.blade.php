<x-layouts.dashboard title="Detail Event">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>

        @if ($errors->any())
            <x-form-errors />
        @endif

        <div class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm">
            <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700 p-6 text-white sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-lime-400/20 blur-3xl"></div>
                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-4xl ring-1 ring-inset ring-white/15"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                        <div>
                            <span class="inline-flex rounded-full bg-lime-400/20 px-3 py-1 text-xs font-bold text-lime-200 ring-1 ring-inset ring-lime-300/20">
                                +{{ number_format($event->points_reward, 0, ',', '.') }} poin kehadiran
                            </span>
                            <h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">{{ $event->title }}</h2>
                        </div>
                    </div>
                    @if ($registration)
                        <x-status-badge :label="$registration->status->label()" :classes="$registration->status->badgeClasses()" class="self-start" />
                    @endif
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-4">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><x-icon name="calendar" class="h-4 w-4" /> Tanggal</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900">{{ $event->starts_at->translatedFormat('l, d F Y') }}</p>
                    <p class="text-xs text-slate-500">Pukul {{ $event->starts_at->format('H:i') }} WIB</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><x-icon name="map-pin" class="h-4 w-4" /> Lokasi</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900">{{ $event->location }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><x-icon name="users" class="h-4 w-4" /> Peserta</p>
                    <p class="mt-1.5 text-sm font-bold text-slate-900">{{ $event->registeredCount() }} terdaftar</p>
                    <p class="text-xs text-slate-500">{{ $event->quota ? 'Kuota '.$event->quota.' peserta' : 'Kuota tidak terbatas' }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-400"><x-icon name="star" class="h-4 w-4" /> Reward</p>
                    <p class="mt-1.5 text-sm font-bold text-emerald-700">{{ number_format($event->points_reward, 0, ',', '.') }} poin</p>
                    <p class="text-xs text-slate-500">Diberikan saat hadir</p>
                </div>
            </div>

            <div class="border-t border-slate-100 p-5 sm:p-6">
                <h3 class="text-base font-bold text-slate-900">Tentang Kegiatan</h3>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>
            </div>

            <div class="border-t border-slate-100 bg-slate-50/60 p-5 sm:p-6">
                @if ($registration && $registration->status->value === 'attended')
                    <div class="flex flex-col gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="flex items-center gap-2 font-semibold text-emerald-900"><x-icon name="check-circle" class="h-5 w-5" /> Kehadiran Anda sudah tercatat!</p>
                            <p class="mt-0.5 text-sm text-emerald-800">Poin sebesar {{ number_format($registration->points_awarded, 0, ',', '.') }} telah ditambahkan ke akun Anda.</p>
                        </div>
                        <a href="{{ route('points.index') }}" class="shrink-0 text-sm font-semibold text-emerald-800 underline-offset-4 hover:underline">Lihat riwayat poin</a>
                    </div>
                @elseif ($registration && $registration->status->value === 'registered')
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="flex items-center gap-2 font-semibold text-slate-900"><x-icon name="check-circle" class="h-5 w-5 text-emerald-600" /> Anda terdaftar pada event ini</p>
                            <p class="mt-0.5 text-sm text-slate-500">Datang ke lokasi kegiatan agar admin dapat mencatat kehadiran dan memberikan poin Anda.</p>
                        </div>
                        <form method="POST" action="{{ route('events.cancel', $event) }}" data-confirm="Batalkan pendaftaran event ini?" data-confirm-title="Batalkan Pendaftaran" data-confirm-action="Ya, Batalkan" data-confirm-tone="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                Batalkan Pendaftaran
                            </button>
                        </form>
                    </div>
                @elseif ($event->hasEnded() || ! $event->is_active)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                        Event ini sudah berakhir atau tidak lagi menerima pendaftaran.
                    </div>
                @elseif ($event->isFull())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-800">
                        Mohon maaf, kuota event ini sudah penuh.
                    </div>
                @else
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">Tertarik ikut kegiatan ini?</p>
                            <p class="mt-0.5 text-sm text-slate-500">
                                Daftar sekarang{{ $event->quota ? ', sisa '.$event->remainingQuota().' kursi' : '' }}. Pendaftaran gratis dan Anda mendapatkan poin saat hadir.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('events.register', $event) }}">
                            @csrf
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700 sm:w-auto">
                                <x-icon name="check-circle" class="h-4 w-4" /> Daftar Event
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>

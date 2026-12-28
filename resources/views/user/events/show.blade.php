<x-layouts.dashboard title="Detail Event">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>

        @if ($errors->any())
            <x-form-errors />
        @endif

        <div class="overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft">
            <div class="h-52 w-full overflow-hidden bg-muted-pill sm:h-64">
                <x-upload-image :path="$event->image" :alt="$event->title" />
            </div>
            <div class="border-b border-hairline bg-butter p-6 sm:p-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold tabular-nums text-forest-deep ring-1 ring-inset ring-hairline">
                            +{{ number_format($event->points_reward, 0, ',', '.') }} poin kehadiran
                        </span>
                        <h2 class="mt-3 text-[24px] font-semibold tracking-tight text-ink sm:text-[30px]">{{ $event->title }}</h2>
                    </div>
                    @if ($registration)
                        <x-status-badge :label="$registration->status->label()" :classes="$registration->status->badgeClasses()" class="self-start" />
                    @endif
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-4">
                <div class="rounded-2xl bg-muted-pill p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A9A59A]"><x-icon name="calendar" class="h-4 w-4" /> Tanggal</p>
                    <p class="mt-1.5 text-sm font-semibold text-ink">{{ user_time($event->starts_at, 'l, d F Y') }}</p>
                    <p class="text-xs text-muted">Pukul {{ user_time($event->starts_at, 'H:i') }} {{ user_timezone_label() }}</p>
                </div>
                <div class="rounded-2xl bg-muted-pill p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A9A59A]"><x-icon name="map-pin" class="h-4 w-4" /> Lokasi</p>
                    <p class="mt-1.5 text-sm font-semibold text-ink">{{ $event->location }}</p>
                </div>
                <div class="rounded-2xl bg-muted-pill p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A9A59A]"><x-icon name="users" class="h-4 w-4" /> Peserta</p>
                    <p class="mt-1.5 text-sm font-semibold text-ink">{{ $event->registeredCount() }} terdaftar</p>
                    <p class="text-xs text-muted">{{ $event->quota ? 'Kuota '.$event->quota.' peserta' : 'Kuota tidak terbatas' }}</p>
                </div>
                <div class="rounded-2xl bg-muted-pill p-4">
                    <p class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-[#A9A59A]"><x-icon name="star" class="h-4 w-4" /> Reward</p>
                    <p class="mt-1.5 text-sm font-semibold text-forest">{{ number_format($event->points_reward, 0, ',', '.') }} poin</p>
                    <p class="text-xs text-muted">Diberikan saat hadir</p>
                </div>
            </div>

            <div class="border-t border-hairline p-5 sm:p-6">
                <h3 class="text-base font-semibold text-ink">Tentang Kegiatan</h3>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $event->description }}</p>
            </div>

            <div class="border-t border-hairline bg-cream p-5 sm:p-6">
                @if ($registration && $registration->status->value === 'attended')
                    <div class="flex flex-col gap-3 rounded-2xl border border-hairline-strong bg-butter p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="flex items-center gap-2 font-semibold text-forest-deep"><x-icon name="check-circle" class="h-5 w-5" /> Kehadiran Anda sudah tercatat!</p>
                            <p class="mt-0.5 text-sm text-forest-deep">Poin sebesar {{ number_format($registration->points_awarded, 0, ',', '.') }} telah ditambahkan ke akun Anda.</p>
                            <p class="mt-1 text-xs text-muted">Kehadiran diverifikasi oleh {{ $registration->attendedBy?->name ?? 'Admin' }} pada {{ user_time($registration->attended_at, 'd F Y · H:i') }}</p>
                        </div>
                        <a href="{{ route('points.index') }}" class="shrink-0 text-sm font-semibold text-forest-deep underline-offset-4 hover:underline">Lihat riwayat poin</a>
                    </div>
                @elseif ($registration && $registration->status->value === 'registered')
                    @if ($event->hasStarted())
                        <div class="rounded-2xl border border-hairline bg-white p-5">
                            <p class="flex items-center gap-2 font-semibold text-ink"><x-icon name="clock" class="h-5 w-5 text-forest" /> Event sudah dimulai</p>
                            <p class="mt-1 text-sm text-muted">Anda terdaftar pada event ini dan pendaftaran sudah ditutup. Hubungi admin di lokasi agar kehadiran Anda dicatat dan poin Anda diberikan.</p>
                        </div>
                    @else
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="flex items-center gap-2 font-semibold text-ink"><x-icon name="check-circle" class="h-5 w-5 text-forest" /> Anda terdaftar pada event ini</p>
                                <p class="mt-0.5 text-sm text-muted">Datang ke lokasi kegiatan agar admin dapat mencatat kehadiran dan memberikan poin Anda. Pendaftaran dapat dibatalkan sebelum event dimulai.</p>
                            </div>
                            <form method="POST" action="{{ route('events.cancel', $event) }}" data-confirm="Batalkan pendaftaran event ini?" data-confirm-title="Batalkan Pendaftaran" data-confirm-action="Ya, Batalkan" data-confirm-tone="danger">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center rounded-full border border-rose-200 bg-white px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                    Batalkan Pendaftaran
                                </button>
                            </form>
                        </div>
                    @endif
                @elseif (! $event->is_active)
                    <div class="rounded-2xl border border-hairline bg-white p-5 text-sm text-muted">
                        Pendaftaran event ini sedang ditutup oleh admin.
                    </div>
                @elseif ($event->hasStarted())
                    <div class="rounded-2xl border border-hairline bg-white p-5 text-sm text-muted">
                        Pendaftaran sudah ditutup karena event telah dimulai atau sudah berlangsung.
                    </div>
                @elseif ($event->isFull())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-800">
                        Mohon maaf, kuota event ini sudah penuh.
                    </div>
                @else
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">Tertarik ikut kegiatan ini?</p>
                            <p class="mt-0.5 text-sm text-muted">
                                Daftar sekarang{{ $event->quota ? ', sisa '.$event->remainingQuota().' kursi' : '' }}. Pendaftaran gratis dan Anda mendapatkan poin saat hadir.
                            </p>
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="clock" class="h-3.5 w-3.5" /> Pendaftaran ditutup saat event dimulai pada {{ user_time($event->starts_at, 'd M Y · H:i') }} {{ user_timezone_label() }}.
                            </p>
                        </div>
                        <form method="POST" action="{{ route('events.register', $event) }}">
                            @csrf
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-forest/20 hover:bg-forest-deep sm:w-auto">
                                <x-icon name="check-circle" class="h-4 w-4" /> Daftar Event
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.dashboard>

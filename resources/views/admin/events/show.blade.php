<x-layouts.dashboard title="Peserta Event">
    <div class="space-y-6">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>

        <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
            <div class="flex flex-col justify-between gap-4 border-b border-hairline p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 overflow-hidden rounded-2xl bg-butter"><x-upload-image :path="$event->image" :alt="$event->title" /></span>
                    <div>
                        <h2 class="text-xl font-semibold text-ink">{{ $event->title }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ user_time($event->starts_at, 'l, d F Y · H:i') }} · {{ $event->location }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-butter px-3 py-1 text-xs font-semibold text-[#5B4A15]">+{{ number_format($event->points_reward, 0, ',', '.') }} poin / peserta hadir</span>
                    <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-hairline bg-white px-3 py-2 text-xs font-semibold text-ink hover:bg-muted-pill">
                        <x-icon name="edit" class="h-4 w-4" /> Ubah Event
                    </a>
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Peserta Terdaftar</p>
                    <p class="mt-1 text-2xl font-semibold text-ink">{{ $event->active_registrations_count }}<span class="text-sm font-semibold text-[#A9A59A]">{{ $event->quota ? ' / '.$event->quota : '' }}</span></p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Sudah Hadir</p>
                    <p class="mt-1 text-2xl font-semibold text-forest">{{ $event->registrations->where('status', \App\Enums\EventRegistrationStatus::Attended)->count() }}</p>
                </div>
                <div class="rounded-xl bg-muted-pill p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#A9A59A]">Sisa Kuota</p>
                    <p class="mt-1 text-2xl font-semibold text-ink">{{ $event->remainingQuota() ?? '∞' }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            <h3 class="text-base font-semibold text-ink">Daftar Peserta</h3>
            <p class="mt-1 text-sm text-muted">Klik "Catat Kehadiran" saat peserta tiba di lokasi untuk memberikan poin secara otomatis.</p>

            @if ($event->registrations->isEmpty())
                <div class="mt-5 rounded-2xl border border-dashed border-hairline-strong p-8 text-center text-sm text-muted">
                    Belum ada pengguna yang mendaftar ke event ini.
                </div>
            @else
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="pb-3 pr-4">Peserta</th>
                                <th class="pb-3 pr-4">Tanggal Daftar</th>
                                <th class="pb-3 pr-4">Status</th>
                                <th class="pb-3 pr-4">Poin</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($event->registrations->sortByDesc('created_at') as $registration)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-ink">{{ $registration->user->name }}</p>
                                        <p class="text-xs text-muted">{{ $registration->user->email }}</p>
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pr-4 text-muted">{{ user_time($registration->created_at, 'd M Y · H:i') }}</td>
                                    <td class="whitespace-nowrap py-3.5 pr-4">
                                        <x-status-badge :label="$registration->status->label()" :classes="$registration->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pr-4 font-semibold {{ $registration->points_awarded > 0 ? 'text-forest' : 'text-[#A9A59A]' }}">
                                        {{ $registration->points_awarded > 0 ? '+'.number_format($registration->points_awarded, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 text-right">
                                        @if ($registration->status->value === 'registered')
                                            @if ($event->hasStarted())
                                                <form method="POST" action="{{ route('admin.events.participants.attend', [$event, $registration]) }}" data-confirm="Catat kehadiran {{ $registration->user->name }} dan berikan {{ number_format($event->points_reward, 0, ',', '.') }} poin?" data-confirm-title="Catat Kehadiran" data-confirm-action="Ya, Catat Kehadiran" data-confirm-tone="primary">
                                                    @csrf
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-forest px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-forest-deep">
                                                        <x-icon name="check-circle" class="h-4 w-4" /> Catat Kehadiran
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-xs text-muted">
                                                    <x-icon name="clock" class="h-3.5 w-3.5" /> Event belum dimulai
                                                </span>
                                            @endif
                                        @elseif ($registration->status->value === 'attended')
                                            <p class="text-xs text-muted">{{ user_time($registration->attended_at, 'd M Y · H:i') }}</p>
                                            <p class="mt-0.5 text-xs text-muted">oleh {{ $registration->attendedBy?->name ?? 'Admin' }}</p>
                                        @else
                                            <span class="text-xs text-[#A9A59A]">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.dashboard>

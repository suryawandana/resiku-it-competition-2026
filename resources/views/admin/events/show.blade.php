<x-layouts.dashboard title="Peserta Event">
    <div class="space-y-6">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>

        <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-3xl"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">{{ $event->title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $event->starts_at->translatedFormat('l, d F Y · H:i') }} · {{ $event->location }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-lime-100 px-3 py-1 text-xs font-bold text-lime-800">+{{ number_format($event->points_reward, 0, ',', '.') }} poin / peserta hadir</span>
                    <a href="{{ route('admin.events.edit', $event) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <x-icon name="edit" class="h-4 w-4" /> Ubah Event
                    </a>
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Peserta Terdaftar</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $event->active_registrations_count }}<span class="text-sm font-semibold text-slate-400">{{ $event->quota ? ' / '.$event->quota : '' }}</span></p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Sudah Hadir</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-700">{{ $event->registrations->where('status', \App\Enums\EventRegistrationStatus::Attended)->count() }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Sisa Kuota</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900">{{ $event->remainingQuota() ?? '∞' }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-base font-bold text-slate-900">Daftar Peserta</h3>
            <p class="mt-1 text-sm text-slate-500">Klik "Catat Kehadiran" saat peserta tiba di lokasi untuk memberikan poin secara otomatis.</p>

            @if ($event->registrations->isEmpty())
                <div class="mt-5 rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                    Belum ada pengguna yang mendaftar ke event ini.
                </div>
            @else
                <div class="mt-5 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="pb-3 pr-4">Peserta</th>
                                <th class="pb-3 pr-4">Tanggal Daftar</th>
                                <th class="pb-3 pr-4">Status</th>
                                <th class="pb-3 pr-4">Poin</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($event->registrations->sortByDesc('created_at') as $registration)
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <p class="font-semibold text-slate-900">{{ $registration->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $registration->user->email }}</p>
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pr-4 text-slate-600">{{ $registration->created_at->translatedFormat('d M Y · H:i') }}</td>
                                    <td class="whitespace-nowrap py-3.5 pr-4">
                                        <x-status-badge :label="$registration->status->label()" :classes="$registration->status->badgeClasses()" />
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pr-4 font-semibold {{ $registration->points_awarded > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $registration->points_awarded > 0 ? '+'.number_format($registration->points_awarded, 0, ',', '.') : '—' }}
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 text-right">
                                        @if ($registration->status->value === 'registered')
                                            <form method="POST" action="{{ route('admin.events.participants.attend', [$event, $registration]) }}" data-confirm="Catat kehadiran {{ $registration->user->name }} dan berikan {{ number_format($event->points_reward, 0, ',', '.') }} poin?" data-confirm-title="Catat Kehadiran" data-confirm-action="Ya, Catat Kehadiran" data-confirm-tone="primary">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                                                    <x-icon name="check-circle" class="h-4 w-4" /> Catat Kehadiran
                                                </button>
                                            </form>
                                        @elseif ($registration->status->value === 'attended')
                                            <span class="text-xs text-slate-500">{{ $registration->attended_at?->translatedFormat('d M Y · H:i') }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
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

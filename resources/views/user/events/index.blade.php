<x-layouts.dashboard title="Event Komunitas">
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Event Komunitas Lingkungan</h2>
            <p class="mt-1 text-sm text-slate-500">Ikuti kegiatan penghijauan dan edukasi lingkungan untuk mendapatkan poin tambahan.</p>
        </div>

        @if ($events->isEmpty())
            <x-empty-state icon="fa-solid fa-tree" title="Belum ada event mendatang" description="Admin belum menjadwalkan event komunitas baru. Silakan kembali lagi nanti." />
        @else
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($events as $event)
                    @php
                        $registration = $myRegistrations->get($event->id);
                        $remaining = $event->remainingQuota();
                    @endphp
                    <a href="{{ route('events.show', $event) }}" class="flex flex-col rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5">
                        <div class="flex items-start justify-between gap-4">
                            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-3xl"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                            <span class="rounded-full bg-lime-100 px-3 py-1 text-xs font-bold text-lime-800">+{{ number_format($event->points_reward, 0, ',', '.') }} poin</span>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $event->title }}</h3>
                        <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>

                        <div class="mt-5 space-y-2 text-sm text-slate-600">
                            <p class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 shrink-0 text-emerald-600" /> {{ $event->starts_at->translatedFormat('l, d M Y · H:i') }}</p>
                            <p class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 shrink-0 text-emerald-600" /> {{ $event->location }}</p>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-2 border-t border-slate-100 pt-4 text-xs">
                            <span class="text-slate-500">
                                {{ $event->registeredCount() }} terdaftar{{ $event->quota ? ' · sisa '.$remaining.' kursi' : '' }}
                            </span>
                            @if ($registration && $registration->status->value === 'registered')
                                <x-status-badge label="Terdaftar" classes="bg-sky-50 text-sky-700 ring-sky-600/20" />
                            @elseif ($registration && $registration->status->value === 'attended')
                                <x-status-badge label="Hadir" classes="bg-emerald-50 text-emerald-700 ring-emerald-600/20" />
                            @elseif ($event->isFull())
                                <x-status-badge label="Kuota Penuh" classes="bg-rose-50 text-rose-700 ring-rose-600/20" />
                            @else
                                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">Lihat detail <x-icon name="arrow-right" class="h-3.5 w-3.5" /></span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$events" />
        @endif
    </div>
</x-layouts.dashboard>

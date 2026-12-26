<x-layouts.dashboard title="Event Komunitas">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Event Komunitas Lingkungan</h2>
            <p class="mt-1 text-sm text-muted">Ikuti kegiatan penghijauan dan edukasi lingkungan untuk mendapatkan poin tambahan.</p>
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
                    <a href="{{ route('events.show', $event) }}" class="flex flex-col overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft transition hover:-translate-y-0.5 hover:border-hairline-strong hover:shadow-float">
                        <div class="relative h-44 w-full overflow-hidden bg-muted-pill">
                            <x-upload-image :path="$event->image" :alt="$event->title" />
                            <span class="absolute right-4 top-4 rounded-full bg-butter px-3 py-1 text-xs font-semibold tabular-nums text-[#5B4A15] shadow-sm">+{{ number_format($event->points_reward, 0, ',', '.') }} poin</span>
                        </div>
                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <h3 class="text-[17px] font-semibold text-ink">{{ $event->title }}</h3>
                            <p class="mt-2 line-clamp-2 flex-1 text-[13.5px] leading-relaxed text-muted">{{ $event->description }}</p>

                            <div class="mt-5 space-y-2 text-[13px] text-muted">
                                <p class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 shrink-0 text-forest" /> {{ $event->starts_at->translatedFormat('l, d M Y · H:i') }}</p>
                                <p class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 shrink-0 text-forest" /> {{ $event->location }}</p>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-2 border-t border-hairline pt-4 text-xs">
                                <span class="text-muted">
                                    {{ $event->registeredCount() }} terdaftar{{ $event->quota ? ' · sisa '.$remaining.' kursi' : '' }}
                                </span>
                                @if ($registration && $registration->status->value === 'registered')
                                    <x-status-badge label="Terdaftar" classes="bg-butter text-forest-deep ring-forest/15" />
                                @elseif ($registration && $registration->status->value === 'attended')
                                    <x-status-badge label="Hadir" classes="bg-butter text-forest ring-forest/20" />
                                @elseif ($event->isFull())
                                    <x-status-badge label="Kuota Penuh" classes="bg-rose-50 text-rose-700 ring-rose-600/20" />
                                @else
                                    <span class="inline-flex items-center gap-1 font-semibold text-forest">Lihat detail <x-icon name="arrow-right" class="h-3.5 w-3.5" /></span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$events" />
        @endif
    </div>
</x-layouts.dashboard>

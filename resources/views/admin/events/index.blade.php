<x-layouts.dashboard title="Event Komunitas">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Event Komunitas</h2>
                <p class="mt-1 text-sm text-muted">Buat dan kelola kegiatan lingkungan serta catat kehadiran peserta untuk memberikan poin.</p>
            </div>
            <a href="{{ route('admin.events.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                <x-icon name="plus" class="h-4 w-4" /> Buat Event Baru
            </a>
        </div>

        @if ($events->isEmpty())
            <x-empty-state icon="tree" title="Belum ada event komunitas" description="Buat event pertama seperti penanaman pohon atau workshop daur ulang untuk menggerakkan komunitas.">
                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-deep">
                    <x-icon name="plus" class="h-4 w-4" /> Buat Event Baru
                </a>
            </x-empty-state>
        @else
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($events as $event)
                    <div class="flex flex-col overflow-hidden rounded-3xl border border-hairline bg-white shadow-soft transition hover:-translate-y-0.5 hover:shadow-float">
                        <div class="relative h-40 w-full overflow-hidden bg-muted-pill">
                            <x-upload-image :path="$event->image" :alt="$event->title" />
                            <span class="absolute left-4 top-4">
                                @if ($event->starts_at->isPast())
                                    <x-status-badge label="Selesai" classes="bg-white text-muted ring-hairline-strong" />
                                @elseif ($event->is_active)
                                    <x-status-badge label="Aktif" classes="bg-butter text-forest ring-forest/20" />
                                @else
                                    <x-status-badge label="Nonaktif" classes="bg-white text-muted ring-hairline-strong" />
                                @endif
                            </span>
                            <span class="absolute right-4 top-4 rounded-full bg-butter px-3 py-1 text-xs font-semibold tabular-nums text-[#5B4A15] shadow-sm">+{{ number_format($event->points_reward, 0, ',', '.') }} poin</span>
                        </div>

                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <h3 class="text-[17px] font-semibold text-ink">{{ $event->title }}</h3>
                            <p class="mt-1 flex items-center gap-1.5 text-xs text-muted"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ user_time($event->starts_at, 'l, d M Y · H:i') }}</p>
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-muted"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $event->location }}</p>
                            <p class="mt-3 line-clamp-2 flex-1 text-[13.5px] leading-relaxed text-muted">{{ $event->description }}</p>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-hairline pt-4">
                                <div class="text-xs text-muted">
                                    <span class="font-semibold text-ink">{{ $event->attended_registrations_count }}</span> hadir ·
                                    <span class="font-semibold text-ink">{{ $event->active_registrations_count }}</span> terdaftar{{ $event->quota ? ' / '.$event->quota : '' }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.events.show', $event) }}" class="inline-flex items-center gap-1.5 rounded-full bg-butter px-3 py-1.5 text-xs font-semibold text-forest hover:bg-muted-pill">
                                        <x-icon name="users" class="h-4 w-4" /> Peserta
                                    </a>
                                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-full p-2 text-muted hover:bg-muted-pill hover:text-ink" title="Ubah">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" data-confirm="Hapus event {{ $event->title }}?" data-confirm-title="Hapus Event" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full p-2 text-muted hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$events" />
        @endif
    </div>
</x-layouts.dashboard>

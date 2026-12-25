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
            <x-empty-state icon="fa-solid fa-tree" title="Belum ada event komunitas" description="Buat event pertama seperti penanaman pohon atau workshop daur ulang untuk menggerakkan komunitas.">
                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forest-deep">
                    <x-icon name="plus" class="h-4 w-4" /> Buat Event Baru
                </a>
            </x-empty-state>
        @else
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($events as $event)
                    <div class="flex flex-col rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-butter text-2xl"><i class="{{ $event->icon }}" aria-hidden="true"></i></span>
                                <div>
                                    <h3 class="font-semibold text-ink">{{ $event->title }}</h3>
                                    <p class="mt-0.5 text-xs text-muted">{{ $event->starts_at->translatedFormat('l, d M Y · H:i') }}</p>
                                </div>
                            </div>
                            @if ($event->starts_at->isPast())
                                <x-status-badge label="Selesai" classes="bg-muted-pill text-muted ring-hairline-strong" />
                            @elseif ($event->is_active)
                                <x-status-badge label="Aktif" classes="bg-butter text-forest ring-forest/20" />
                            @else
                                <x-status-badge label="Nonaktif" classes="bg-muted-pill text-muted ring-hairline-strong" />
                            @endif
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-muted-pill px-2.5 py-1 font-medium text-muted">
                                <x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $event->location }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-butter px-2.5 py-1 font-semibold text-[#5B4A15]">
                                +{{ number_format($event->points_reward, 0, ',', '.') }} poin
                            </span>
                        </div>

                        <div class="mt-4 flex-1 text-sm text-muted">
                            {{ \Illuminate\Support\Str::limit($event->description, 120) }}
                        </div>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-hairline pt-4">
                            <div class="text-xs text-muted">
                                <span class="font-semibold text-ink">{{ $event->attended_registrations_count }}</span> hadir ·
                                <span class="font-semibold text-ink">{{ $event->active_registrations_count }}</span> terdaftar{{ $event->quota ? ' / '.$event->quota : '' }}
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.events.show', $event) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-butter px-3 py-1.5 text-xs font-semibold text-forest hover:bg-muted-pill">
                                    <x-icon name="users" class="h-4 w-4" /> Peserta
                                </a>
                                <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg p-2 text-muted hover:bg-muted-pill hover:text-ink" title="Ubah">
                                    <x-icon name="edit" class="h-4 w-4" />
                                </a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" data-confirm="Hapus event {{ $event->title }}?" data-confirm-title="Hapus Event" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg p-2 text-muted hover:bg-rose-50 hover:text-rose-600" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-pagination :paginator="$events" />
        @endif
    </div>
</x-layouts.dashboard>

<x-layouts.dashboard title="Pengguna">
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-[20px] font-semibold tracking-tight text-ink">Daftar Pengguna</h2>
                <p class="mt-1 text-sm text-muted">Kelola akun anggota dan administrator. Anda dapat membuat akun admin tambahan maupun menghapus akun.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-forest-deep">
                <x-icon name="plus" class="h-4 w-4" /> Tambah Akun
            </a>
        </div>

        @if ($users->isEmpty())
            <x-empty-state icon="users" title="Belum ada pengguna terdaftar" description="Pengguna yang mendaftar melalui halaman registrasi akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-4 py-3.5">Pengguna</th>
                                <th class="px-4 py-3.5">Peran</th>
                                <th class="px-4 py-3.5">Saldo Poin</th>
                                <th class="px-4 py-3.5">Sampah Disetor</th>
                                <th class="px-4 py-3.5">Setoran</th>
                                <th class="px-4 py-3.5">Penukaran</th>
                                <th class="px-4 py-3.5">Event</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($users as $user)
                                <tr class="hover:bg-cream">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($user->avatar)
                                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 shrink-0 rounded-full object-cover">
                                            @else
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-butter text-sm font-semibold text-forest-deep">
                                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $user->name }}</p>
                                                <p class="text-xs text-muted">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        @if ($user->isAdmin())
                                            <x-status-badge label="Admin" classes="bg-butter text-forest-deep ring-forest/15" />
                                        @else
                                            <x-status-badge label="Pengguna" classes="bg-muted-pill text-muted ring-hairline-strong" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold tabular-nums text-forest">{{ number_format($user->points, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ number_format((float) ($user->approved_weight ?? 0), 1, ',', '.') }} kg</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $user->waste_deposits_count }}x</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $user->redemptions_count }}x</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-muted">{{ $user->event_registrations_count }}x</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1.5 rounded-full border border-hairline-strong bg-white px-3 py-1.5 text-xs font-semibold text-ink transition hover:bg-muted-pill">
                                                <x-icon name="edit" class="h-3.5 w-3.5" /> Ubah
                                            </a>
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Hapus akun {{ $user->name }} ({{ $user->email }})? Seluruh data terkait akan ikut terhapus." data-confirm-title="Hapus Akun" data-confirm-action="Ya, Hapus" data-confirm-tone="danger">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                                        <x-icon name="trash" class="h-3.5 w-3.5" /> Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <x-pagination :paginator="$users" />
        @endif
    </div>
</x-layouts.dashboard>

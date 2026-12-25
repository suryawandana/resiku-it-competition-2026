<x-layouts.dashboard title="Pengguna">
    <div class="space-y-6">
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Daftar Pengguna</h2>
            <p class="mt-1 text-sm text-muted">Pantau kontribusi dan saldo poin seluruh anggota Resiku.</p>
        </div>

        @if ($users->isEmpty())
            <x-empty-state icon="fa-solid fa-users" title="Belum ada pengguna terdaftar" description="Pengguna yang mendaftar melalui halaman registrasi akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-hairline bg-white shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-hairline text-sm">
                        <thead class="bg-muted-pill text-left text-xs font-semibold uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3.5">Pengguna</th>
                                <th class="px-5 py-3.5">Saldo Poin</th>
                                <th class="px-5 py-3.5">Sampah Disetor</th>
                                <th class="px-5 py-3.5">Setoran</th>
                                <th class="px-5 py-3.5">Penukaran</th>
                                <th class="px-5 py-3.5">Event</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @foreach ($users as $user)
                                <tr class="hover:bg-cream">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-butter text-sm font-semibold text-forest-deep">
                                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink">{{ $user->name }}</p>
                                                <p class="text-xs text-muted">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-forest">{{ number_format($user->points, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ number_format((float) ($user->approved_weight ?? 0), 1, ',', '.') }} kg</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $user->waste_deposits_count }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $user->redemptions_count }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-muted">{{ $user->event_registrations_count }}x</td>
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

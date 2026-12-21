<x-layouts.dashboard title="Pengguna">
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Daftar Pengguna</h2>
            <p class="mt-1 text-sm text-slate-500">Pantau kontribusi dan saldo poin seluruh anggota Resiku.</p>
        </div>

        @if ($users->isEmpty())
            <x-empty-state icon="fa-solid fa-users" title="Belum ada pengguna terdaftar" description="Pengguna yang mendaftar melalui halaman registrasi akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Pengguna</th>
                                <th class="px-5 py-3.5">Saldo Poin</th>
                                <th class="px-5 py-3.5">Sampah Disetor</th>
                                <th class="px-5 py-3.5">Setoran</th>
                                <th class="px-5 py-3.5">Penukaran</th>
                                <th class="px-5 py-3.5">Event</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $user)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800">
                                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-bold text-emerald-700">{{ number_format($user->points, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ number_format((float) ($user->approved_weight ?? 0), 1, ',', '.') }} kg</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $user->waste_deposits_count }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $user->redemptions_count }}x</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $user->event_registrations_count }}x</td>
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

<x-layouts.dashboard title="Ubah Event Komunitas">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Ubah Event Komunitas</h2>
            <p class="mt-1 text-sm text-slate-500">Perubahan informasi event akan langsung terlihat oleh pengguna.</p>
        </div>

        <form method="POST" action="{{ route('admin.events.update', $event) }}" class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
            @include('admin.events._form')
        </form>
    </div>
</x-layouts.dashboard>

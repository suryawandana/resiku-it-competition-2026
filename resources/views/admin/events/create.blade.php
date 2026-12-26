<x-layouts.dashboard title="Buat Event Komunitas">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.events.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar event
        </a>
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Buat Event Komunitas Baru</h2>
            <p class="mt-1 text-sm text-muted">Event aktif akan langsung tampil di halaman event pengguna dan halaman utama.</p>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.events.store') }}" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @include('admin.events._form')
        </form>
    </div>
</x-layouts.dashboard>

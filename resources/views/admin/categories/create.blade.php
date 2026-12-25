<x-layouts.dashboard title="Tambah Kategori Sampah">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar kategori
        </a>
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Tambah Kategori Sampah</h2>
            <p class="mt-1 text-sm text-muted">Kategori baru akan langsung tersedia di formulir setor sampah pengguna.</p>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @include('admin.categories._form')
        </form>
    </div>
</x-layouts.dashboard>

<x-layouts.dashboard title="Tambah Kategori Sampah">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-emerald-700">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar kategori
        </a>
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Tambah Kategori Sampah</h2>
            <p class="mt-1 text-sm text-slate-500">Kategori baru akan langsung tersedia di formulir setor sampah pengguna.</p>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm sm:p-6">
            @include('admin.categories._form')
        </form>
    </div>
</x-layouts.dashboard>

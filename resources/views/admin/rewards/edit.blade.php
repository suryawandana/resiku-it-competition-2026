<x-layouts.dashboard title="Ubah Hadiah">
    <div class="mx-auto max-w-2xl space-y-6">
        <a href="{{ route('admin.rewards.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-forest">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke katalog hadiah
        </a>
        <div>
            <h2 class="text-[20px] font-semibold tracking-tight text-ink">Ubah Hadiah</h2>
            <p class="mt-1 text-sm text-muted">Perbarui informasi, harga poin, atau stok hadiah.</p>
        </div>

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.rewards.update', $reward) }}" class="rounded-2xl border border-hairline bg-white p-5 shadow-soft sm:p-6">
            @include('admin.rewards._form')
        </form>
    </div>
</x-layouts.dashboard>

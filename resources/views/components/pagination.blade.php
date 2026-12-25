@props(['paginator'])

@if ($paginator->hasPages())
    <div {{ $attributes->merge(['class' => 'mt-6 flex flex-col items-center justify-between gap-3 sm:flex-row']) }}>
        <p class="text-[13px] text-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>
        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-full border border-hairline bg-white px-3.5 py-1.5 text-[13px] text-muted/60">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="inline-flex items-center rounded-full border border-hairline bg-white px-3.5 py-1.5 text-[13px] font-medium text-ink hover:bg-muted-pill">Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-forest text-[13px] font-semibold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-hairline bg-white text-[13px] font-medium text-ink hover:bg-muted-pill">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="inline-flex items-center rounded-full border border-hairline bg-white px-3.5 py-1.5 text-[13px] font-medium text-ink hover:bg-muted-pill">Berikutnya</a>
            @else
                <span class="inline-flex items-center rounded-full border border-hairline bg-white px-3.5 py-1.5 text-[13px] text-muted/60">Berikutnya</span>
            @endif
        </div>
    </div>
@endif

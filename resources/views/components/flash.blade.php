@if (session('success') || session('error'))
    <div class="pointer-events-none fixed right-4 top-4 z-[80] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2" data-flash>
        @if (session('success'))
            <div class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-hairline bg-white p-4 text-sm text-ink shadow-float">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-butter text-forest-deep">
                    <x-icon name="check-circle" class="h-4 w-4" />
                </span>
                <p class="flex-1 pt-1 text-[13.5px] font-medium leading-relaxed">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-rose-200 bg-white p-4 text-sm text-ink shadow-float">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-700">
                    <x-icon name="alert" class="h-4 w-4" />
                </span>
                <p class="flex-1 pt-1 text-[13.5px] font-medium leading-relaxed">{{ session('error') }}</p>
            </div>
        @endif
    </div>
@endif

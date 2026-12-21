@if (session('success') || session('error'))
    <div class="pointer-events-none fixed right-4 top-4 z-[80] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2" data-flash>
        @if (session('success'))
            <div class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 shadow-lg">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                    <x-icon name="check-circle" class="h-4 w-4" />
                </span>
                <p class="flex-1 font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="pointer-events-auto flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 shadow-lg">
                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                    <x-icon name="alert" class="h-4 w-4" />
                </span>
                <p class="flex-1 font-medium">{{ session('error') }}</p>
            </div>
        @endif
    </div>
@endif

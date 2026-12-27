<div id="confirm-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message">
    <div class="absolute inset-0 bg-ink/50" data-confirm-cancel></div>

    <div class="relative w-full max-w-md rounded-3xl border border-hairline bg-white p-6 shadow-float">
        <div class="flex items-start gap-4">
            <span id="confirm-icon" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-base text-rose-700">
                <span data-confirm-icon="danger"><x-icon name="alert" class="h-5 w-5" /></span>
                <span data-confirm-icon="primary" class="hidden"><x-icon name="circle-question" class="h-5 w-5" /></span>
            </span>
            <div class="min-w-0 flex-1">
                <h3 id="confirm-title" class="text-[18px] font-semibold tracking-tight text-ink">Konfirmasi</h3>
                <p id="confirm-message" class="mt-1.5 text-[13.5px] leading-relaxed text-muted"></p>
            </div>
            <button type="button" data-confirm-cancel class="shrink-0 rounded-full p-1.5 text-muted transition hover:bg-muted-pill hover:text-ink" aria-label="Tutup">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
            <button type="button" id="confirm-cancel" data-confirm-cancel class="inline-flex items-center justify-center rounded-full border border-hairline-strong bg-white px-5 py-2.5 text-sm font-semibold text-ink transition hover:bg-muted-pill">
                Batal
            </button>
            <button type="button" id="confirm-ok" class="inline-flex items-center justify-center gap-2 rounded-full bg-rose-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-rose-700/20 transition hover:bg-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-600 focus:ring-offset-2">
                <x-icon name="check" class="h-4 w-4" />
                <span id="confirm-action">Ya, Lanjutkan</span>
            </button>
        </div>
    </div>
</div>

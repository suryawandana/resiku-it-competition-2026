<div id="confirm-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-confirm-cancel></div>

    <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl">
        <div class="flex items-start gap-4">
            <span id="confirm-icon" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-xl text-rose-600">
                <i id="confirm-icon-symbol" class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            </span>
            <div class="min-w-0 flex-1">
                <h3 id="confirm-title" class="text-lg font-bold text-slate-900">Konfirmasi</h3>
                <p id="confirm-message" class="mt-1.5 text-sm leading-relaxed text-slate-600"></p>
            </div>
            <button type="button" data-confirm-cancel class="shrink-0 rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
            </button>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <button type="button" id="confirm-cancel" data-confirm-cancel class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Batal
            </button>
            <button type="button" id="confirm-ok" class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-rose-600/20 transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                <i class="fa-solid fa-check text-sm" aria-hidden="true"></i>
                <span id="confirm-action">Ya, Lanjutkan</span>
            </button>
        </div>
    </div>
</div>

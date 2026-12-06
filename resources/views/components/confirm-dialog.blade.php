<div id="spk-confirm-dialog" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="spk-confirm-title" aria-hidden="true">
    <div data-confirm-backdrop class="fixed inset-0 bg-[#172B29]/50"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-[#E5ECE9] bg-white p-6 shadow-xl">
            <h2 id="spk-confirm-title" data-confirm-title class="font-heading text-lg font-semibold text-[#172B29]">
                Konfirmasi Hapus
            </h2>
            <p data-confirm-message class="mt-2 text-sm leading-relaxed text-[#526461]">
                Apakah Anda yakin ingin menghapus data ini?
            </p>
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    data-confirm-cancel
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                >
                    Batal
                </button>
                <button
                    type="button"
                    data-confirm-submit
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#991B1B] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#7F1D1D]"
                >
                    Hapus
                </button>
            </div>
        </div>
    </div>
</div>

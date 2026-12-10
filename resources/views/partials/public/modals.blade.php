<!-- ========================================== -->
<!-- MODALS (LIGHTBOX & TOAST)                  -->
<!-- ========================================== -->

<!-- Gallery Lightbox Modal -->
<div id="lightbox-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm">
    <button id="close-lightbox" type="button" class="absolute top-4 right-4 p-2.5 rounded-lg bg-white/15 hover:bg-white/25 text-white transition-colors" aria-label="Tutup Lightbox">
        <i data-lucide="x" class="w-6 h-6"></i>
    </button>

    <div class="max-w-3xl w-full modal-enter">
        <div class="bg-white rounded-lg overflow-hidden shadow-2xl">
            <div id="lightbox-visual" class="aspect-[16/10] bg-slate-100 flex items-center justify-center overflow-hidden">
                <img id="lightbox-img" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border-t border-slate-200">
                <div>
                    <p id="lightbox-category" class="text-xs font-bold text-brand-red uppercase tracking-wider"></p>
                    <h4 id="lightbox-caption" class="font-heading font-bold text-slate-900 text-base mt-1"></h4>
                    <p id="lightbox-desc" class="text-sm text-slate-600 mt-0.5"></p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button id="lightbox-prev" type="button" class="p-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition-colors" aria-label="Foto Sebelumnya">
                        <i data-lucide="chevron-left" class="w-5 h-5"></i>
                    </button>
                    <button id="lightbox-next" type="button" class="p-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition-colors" aria-label="Foto Selanjutnya">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 hidden items-center gap-2.5 px-5 py-3 rounded-lg bg-slate-900 text-white text-sm font-medium shadow-xl">
    <i data-lucide="info" class="w-4 h-4 text-brand-red shrink-0"></i>
    <span id="toast-message"></span>
</div>

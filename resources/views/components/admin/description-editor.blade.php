@props([
    'name' => 'description',
    'value' => '',
    'id' => 'ejobs-desc-editor',
])

<div class="ejobs-editor-wrapper space-y-2" data-editor-wrapper="{{ $id }}">
    <!-- Toolbar -->
    <div class="flex flex-wrap items-center gap-1.5 rounded-t-lg border border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 p-2">
        <button type="button" data-cmd="bold" class="px-2.5 py-1.5 rounded text-xs font-bold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Tebal">B</button>
        <button type="button" data-cmd="italic" class="px-2.5 py-1.5 rounded text-xs italic font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Miring">I</button>
        <button type="button" data-cmd="underline" class="px-2.5 py-1.5 rounded text-xs underline font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Garis Bawah">U</button>

        <span class="h-5 w-px bg-zinc-300 dark:bg-zinc-600 mx-1"></span>

        <button type="button" data-block="h3" class="px-2.5 py-1.5 rounded text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Subjudul">H3</button>
        <button type="button" data-block="p" class="px-2.5 py-1.5 rounded text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Paragraf">P</button>
        <button type="button" data-cmd="insertUnorderedList" class="px-2.5 py-1.5 rounded text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Daftar Bullet">&bull; List</button>
        <button type="button" data-cmd="insertOrderedList" class="px-2.5 py-1.5 rounded text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:bg-zinc-200 dark:hover:bg-zinc-700" title="Daftar Angka">1. List</button>

        <span class="h-5 w-px bg-zinc-300 dark:bg-zinc-600 mx-1"></span>

        <button type="button" data-action="toggle-link" class="px-2.5 py-1.5 rounded text-xs font-semibold bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-600 text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-700">
            + Sisipkan Link
        </button>
        <button type="button" data-action="toggle-button" class="px-2.5 py-1.5 rounded text-xs font-semibold bg-brand-blue text-white hover:bg-brand-blueDark">
            + Tombol Lamar
        </button>

        <span class="flex-1"></span>

        <button type="button" data-action="toggle-source" class="px-2.5 py-1.5 rounded text-xs font-mono text-zinc-600 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700">
            &lt;/&gt; HTML
        </button>
    </div>

    <!-- Inline Insert Link Panel -->
    <div data-panel="link" class="hidden rounded-lg border border-zinc-300 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/80 p-3 grid grid-cols-1 sm:grid-cols-12 gap-2 items-end">
        <div class="sm:col-span-4">
            <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-300 mb-1">Teks Link</label>
            <input type="text" data-input="link-text" placeholder="Contoh: Isi Formulir Pendaftaran" class="w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-1.5 text-sm">
        </div>
        <div class="sm:col-span-6">
            <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-300 mb-1">URL Tujuan</label>
            <input type="url" data-input="link-url" placeholder="https://forms.gle/..." class="w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-1.5 text-sm">
        </div>
        <div class="sm:col-span-2 flex gap-1.5">
            <button type="button" data-action="insert-link" class="w-full rounded-md bg-brand-blue px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-blueDark">Pasang</button>
        </div>
    </div>

    <!-- Inline Insert CTA Button Panel -->
    <div data-panel="button" class="hidden rounded-lg border border-blue-200 dark:border-blue-800 bg-blue-50/70 dark:bg-blue-950/30 p-3 grid grid-cols-1 sm:grid-cols-12 gap-2 items-end">
        <div class="sm:col-span-4">
            <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-200 mb-1">Label Tombol Lamar</label>
            <input type="text" data-input="btn-text" value="Lamar Sekarang" class="w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-1.5 text-sm">
        </div>
        <div class="sm:col-span-5">
            <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-200 mb-1">Link / URL Pendaftaran</label>
            <input type="url" data-input="btn-url" placeholder="https://..." class="w-full rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-3 py-1.5 text-sm">
        </div>
        <div class="sm:col-span-3 flex gap-1.5">
            <select data-input="btn-color" class="rounded-md border border-zinc-300 dark:border-zinc-600 bg-white dark:bg-zinc-900 px-2 py-1.5 text-xs">
                <option value="blue">Biru</option>
                <option value="red">Merah</option>
            </select>
            <button type="button" data-action="insert-button" class="flex-1 rounded-md bg-brand-red px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-redDark">Sisipkan</button>
        </div>
    </div>

    <!-- Visual Editable Surface -->
    <div
        data-editor-surface
        contenteditable="true"
        class="job-description-content min-h-[220px] rounded-b-lg border border-t-0 border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 text-sm text-zinc-800 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-brand-blue"
    >{!! $value !!}</div>

    <!-- Hidden / Toggleable Raw HTML Textarea -->
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="8"
        class="hidden w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-zinc-950 text-zinc-100 font-mono text-xs p-3"
    >{{ $value }}</textarea>
</div>

<script>
    (function () {
        const initEditors = () => {
            document.querySelectorAll('[data-editor-wrapper]').forEach((wrapper) => {
                if (wrapper.dataset.initialized === '1') return;
                wrapper.dataset.initialized = '1';

                const surface = wrapper.querySelector('[data-editor-surface]');
                const textarea = wrapper.querySelector('textarea');
                const linkPanel = wrapper.querySelector('[data-panel="link"]');
                const btnPanel = wrapper.querySelector('[data-panel="button"]');
                let sourceMode = false;

                const syncToTextarea = () => {
                    if (!sourceMode) {
                        textarea.value = surface.innerHTML.trim();
                    }
                };

                surface.addEventListener('input', syncToTextarea);
                surface.addEventListener('blur', syncToTextarea);

                const form = wrapper.closest('form');
                if (form) {
                    form.addEventListener('submit', syncToTextarea);
                }

                wrapper.querySelectorAll('[data-cmd]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        surface.focus();
                        document.execCommand(btn.dataset.cmd, false, null);
                        syncToTextarea();
                    });
                });

                wrapper.querySelectorAll('[data-block]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        surface.focus();
                        document.execCommand('formatBlock', false, '<' + btn.dataset.block + '>');
                        syncToTextarea();
                    });
                });

                wrapper.querySelector('[data-action="toggle-link"]')?.addEventListener('click', () => {
                    btnPanel.classList.add('hidden');
                    linkPanel.classList.toggle('hidden');
                });

                wrapper.querySelector('[data-action="toggle-button"]')?.addEventListener('click', () => {
                    linkPanel.classList.add('hidden');
                    btnPanel.classList.toggle('hidden');
                });

                wrapper.querySelector('[data-action="insert-link"]')?.addEventListener('click', () => {
                    const text = wrapper.querySelector('[data-input="link-text"]').value.trim();
                    const url = wrapper.querySelector('[data-input="link-url"]').value.trim();
                    if (!url) return;

                    const safeText = (text || url).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
                    const safeUrl = url.replace(/"/g, '&quot;');
                    surface.focus();
                    document.execCommand('insertHTML', false, `<a href="${safeUrl}" target="_blank" rel="noopener noreferrer">${safeText}</a>`);
                    syncToTextarea();
                    linkPanel.classList.add('hidden');
                    wrapper.querySelector('[data-input="link-text"]').value = '';
                    wrapper.querySelector('[data-input="link-url"]').value = '';
                });

                wrapper.querySelector('[data-action="insert-button"]')?.addEventListener('click', () => {
                    const text = wrapper.querySelector('[data-input="btn-text"]').value.trim() || 'Lamar Sekarang';
                    const url = wrapper.querySelector('[data-input="btn-url"]').value.trim();
                    const color = wrapper.querySelector('[data-input="btn-color"]').value;
                    if (!url) return;

                    const safeText = text.replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
                    const safeUrl = url.replace(/"/g, '&quot;');
                    const cls = color === 'red' ? 'ejobs-apply-btn ejobs-apply-btn-red' : 'ejobs-apply-btn';

                    surface.focus();
                    document.execCommand('insertHTML', false, `<p><a href="${safeUrl}" target="_blank" rel="noopener noreferrer" class="${cls}">${safeText}</a></p>`);
                    syncToTextarea();
                    btnPanel.classList.add('hidden');
                    wrapper.querySelector('[data-input="btn-url"]').value = '';
                });

                wrapper.querySelector('[data-action="toggle-source"]')?.addEventListener('click', () => {
                    sourceMode = !sourceMode;
                    if (sourceMode) {
                        textarea.value = surface.innerHTML.trim();
                        surface.classList.add('hidden');
                        textarea.classList.remove('hidden');
                    } else {
                        surface.innerHTML = textarea.value;
                        textarea.classList.add('hidden');
                        surface.classList.remove('hidden');
                    }
                });
            });
        };

        document.addEventListener('DOMContentLoaded', initEditors);
        document.addEventListener('livewire:navigated', initEditors);
        if (document.readyState !== 'loading') {
            initEditors();
        }
    })();
</script>

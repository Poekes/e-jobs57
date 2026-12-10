@props([
    'name',
    'label',
    'helper' => null,
    'addLabel' => 'Tambah Item',
    'placeholder' => 'Masukkan poin...',
    'items' => [],
])

@php
    $initialItems = collect(old($name, $items))
        ->map(fn ($v) => trim((string) $v))
        ->filter(fn ($v) => $v !== '')
        ->values()
        ->all();

    if ($initialItems === []) {
        $initialItems = [''];
    }
@endphp

<div class="space-y-3" data-repeater data-repeater-name="{{ $name }}" data-repeater-placeholder="{{ $placeholder }}">
    <div>
        <label class="block text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $label }}</label>
        @if ($helper)
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $helper }}</p>
        @endif
    </div>

    <div data-repeater-list class="space-y-2">
        @foreach ($initialItems as $index => $item)
            <div data-repeater-row class="flex items-center gap-2">
                <span data-repeater-num class="w-7 h-9 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 text-xs font-semibold text-zinc-600 dark:text-zinc-300 flex items-center justify-center shrink-0">
                    {{ $index + 1 }}
                </span>
                <input
                    type="text"
                    name="{{ $name }}[]"
                    value="{{ $item }}"
                    placeholder="{{ $placeholder }}"
                    class="flex-1 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-brand-blue"
                >
                <button
                    type="button"
                    data-repeater-remove
                    class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-500 hover:text-red-600 hover:border-red-300 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors shrink-0"
                    title="Hapus baris"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endforeach
    </div>

    <button
        type="button"
        data-repeater-add
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-dashed border-brand-blue/60 text-brand-blue hover:bg-brand-blueSoft/60 text-xs font-semibold transition-colors"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        <span>{{ $addLabel }}</span>
    </button>
</div>

@once
    <script>
        (function () {
            const initRepeaters = () => {
                document.querySelectorAll('[data-repeater]').forEach((repeater) => {
                    if (repeater.dataset.initialized === '1') return;
                    repeater.dataset.initialized = '1';

                    const list = repeater.querySelector('[data-repeater-list]');
                    const addBtn = repeater.querySelector('[data-repeater-add]');
                    const fieldName = repeater.dataset.repeaterName;
                    const placeholder = repeater.dataset.repeaterPlaceholder || '';

                    const renumber = () => {
                        list.querySelectorAll('[data-repeater-row]').forEach((row, idx) => {
                            const num = row.querySelector('[data-repeater-num]');
                            if (num) num.textContent = String(idx + 1);
                        });
                    };

                    const createRow = (val = '') => {
                        const row = document.createElement('div');
                        row.setAttribute('data-repeater-row', '');
                        row.className = 'flex items-center gap-2';
                        row.innerHTML = `
                            <span data-repeater-num class="w-7 h-9 rounded-lg bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 text-xs font-semibold text-zinc-600 dark:text-zinc-300 flex items-center justify-center shrink-0"></span>
                            <input type="text" name="${fieldName}[]" class="flex-1 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                            <button type="button" data-repeater-remove class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-700 text-zinc-500 hover:text-red-600 hover:border-red-300 hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors shrink-0" title="Hapus baris">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        `;
                        const input = row.querySelector('input');
                        input.placeholder = placeholder;
                        input.value = val;
                        return row;
                    };

                    addBtn?.addEventListener('click', () => {
                        const row = createRow('');
                        list.appendChild(row);
                        renumber();
                        row.querySelector('input')?.focus();
                    });

                    list.addEventListener('click', (e) => {
                        const removeBtn = e.target.closest('[data-repeater-remove]');
                        if (!removeBtn) return;

                        const rows = list.querySelectorAll('[data-repeater-row]');
                        const row = removeBtn.closest('[data-repeater-row]');
                        if (rows.length <= 1) {
                            const input = row.querySelector('input');
                            if (input) input.value = '';
                            input?.focus();
                            return;
                        }
                        row.remove();
                        renumber();
                    });
                });
            };

            document.addEventListener('DOMContentLoaded', initRepeaters);
            document.addEventListener('livewire:navigated', initRepeaters);
            if (document.readyState !== 'loading') {
                initRepeaters();
            }
        })();
    </script>
@endonce

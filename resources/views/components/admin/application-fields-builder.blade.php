@props([
    'fields' => [],
    'defaultTemplate' => null,
    'showTemplateButton' => false,
])

@php
    $fieldTypes = \App\Models\JobApplicationField::FIELD_TYPES;

    $rawOld = old('custom_fields');
    $sourceFields = is_array($rawOld) ? $rawOld : $fields;

    $normalizedFields = collect($sourceFields)
        ->filter(fn ($item) => is_array($item))
        ->map(function (array $item): array {
            $optionsText = $item['options_text'] ?? '';
            if ($optionsText === '' && ! empty($item['options']) && is_array($item['options'])) {
                $optionsText = implode(', ', $item['options']);
            }

            return [
                'id' => $item['id'] ?? '',
                'label' => (string) ($item['label'] ?? ''),
                'field_type' => (string) ($item['field_type'] ?? 'text'),
                'placeholder' => (string) ($item['placeholder'] ?? ''),
                'helper_text' => (string) ($item['helper_text'] ?? ''),
                'options_text' => (string) $optionsText,
                'is_required' => filter_var($item['is_required'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        })
        ->values()
        ->all();

    $presets = [
        [
            'title' => '+ Tinggi Badan',
            'label' => 'Tinggi Badan (cm)',
            'field_type' => 'number',
            'placeholder' => 'Contoh: 168',
            'helper_text' => 'Masukkan tinggi badan dalam sentimeter.',
            'options_text' => '',
            'is_required' => true,
        ],
        [
            'title' => '+ Upload CV (PDF)',
            'label' => 'Upload CV / Daftar Riwayat Hidup',
            'field_type' => 'file',
            'placeholder' => '',
            'helper_text' => 'Format PDF, JPG, atau PNG maksimal 5 MB.',
            'options_text' => '',
            'is_required' => true,
        ],
        [
            'title' => '+ Upload KTP / Ijazah',
            'label' => 'Upload Scan KTP & Ijazah Terakhir',
            'field_type' => 'file',
            'placeholder' => '',
            'helper_text' => 'Gabungkan dalam 1 file PDF atau gambar jelas.',
            'options_text' => '',
            'is_required' => true,
        ],
        [
            'title' => '+ Pilihan Shift',
            'label' => 'Kesediaan Bekerja Shift',
            'field_type' => 'radio',
            'placeholder' => '',
            'helper_text' => '',
            'options_text' => 'Bersedia Shift, Hanya Non-Shift',
            'is_required' => true,
        ],
        [
            'title' => '+ Syarat Persetujuan',
            'label' => 'Saya bersedia mengikuti seluruh tahapan seleksi dan penempatan kerja.',
            'field_type' => 'checkbox',
            'placeholder' => '',
            'helper_text' => '',
            'options_text' => '',
            'is_required' => true,
        ],
    ];
@endphp

<div
    class="space-y-4"
    data-field-builder
    data-field-types='@json($fieldTypes)'
    @if ($showTemplateButton && is_array($defaultTemplate))
        data-default-template='@json($defaultTemplate)'
    @endif
>
    <input type="hidden" name="has_custom_fields_section" value="1">

    <!-- Quick Presets & Template Bar -->
    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/60 p-3">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 mr-1">Tambah Cepat:</span>
            @foreach ($presets as $preset)
                <button
                    type="button"
                    data-preset='@json($preset)'
                    class="px-2.5 py-1 rounded-md bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-600 text-xs font-medium text-zinc-700 dark:text-zinc-200 hover:border-brand-blue hover:text-brand-blue transition-colors cursor-pointer"
                >
                    {{ $preset['title'] }}
                </button>
            @endforeach
        </div>

        @if ($showTemplateButton && is_array($defaultTemplate))
            <button
                type="button"
                data-load-template
                class="px-3 py-1.5 rounded-md bg-brand-blueSoft text-brand-blue hover:bg-brand-blue hover:text-white text-xs font-semibold transition-colors cursor-pointer"
            >
                Muat Template Default
            </button>
        @endif
    </div>

    <!-- Fields Container -->
    <div data-builder-list class="space-y-3">
        @foreach ($normalizedFields as $index => $item)
            @php
                $showOptions = in_array($item['field_type'], ['select', 'radio'], true);
            @endphp
            <div data-builder-row class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50/60 dark:bg-zinc-800/40 p-4 space-y-3">
                <input type="hidden" data-field-input="id" name="custom_fields[{{ $index }}][id]" value="{{ $item['id'] }}">

                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span data-row-number class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-brand-blue text-white text-xs font-bold">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Inputan Pelamar</span>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" data-move-up class="px-2 py-1 rounded border border-zinc-300 dark:border-zinc-600 text-xs text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 cursor-pointer" title="Geser ke atas">&uarr;</button>
                        <button type="button" data-move-down class="px-2 py-1 rounded border border-zinc-300 dark:border-zinc-600 text-xs text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 cursor-pointer" title="Geser ke bawah">&darr;</button>
                        <button type="button" data-remove-row class="px-2.5 py-1 rounded border border-red-200 dark:border-red-900/50 text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30 cursor-pointer">Hapus</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-6">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Label / Pertanyaan / Syarat *</label>
                        <input
                            type="text"
                            data-field-input="label"
                            name="custom_fields[{{ $index }}][label]"
                            value="{{ $item['label'] }}"
                            placeholder="Contoh: Upload CV Terbaru (PDF)"
                            class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100"
                        >
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Tipe Input</label>
                        <select
                            data-field-input="field_type"
                            name="custom_fields[{{ $index }}][field_type]"
                            class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100"
                        >
                            @foreach ($fieldTypes as $typeKey => $typeLabel)
                                <option value="{{ $typeKey }}" @selected($item['field_type'] === $typeKey)>{{ $typeLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2 flex items-end pb-2">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 cursor-pointer">
                            <input
                                type="checkbox"
                                data-field-input="is_required"
                                name="custom_fields[{{ $index }}][is_required]"
                                value="1"
                                @checked($item['is_required'])
                                class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue"
                            >
                            <span>Wajib diisi</span>
                        </label>
                    </div>

                    <div class="sm:col-span-6">
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Placeholder (Opsional)</label>
                        <input
                            type="text"
                            data-field-input="placeholder"
                            name="custom_fields[{{ $index }}][placeholder]"
                            value="{{ $item['placeholder'] }}"
                            placeholder="Contoh teks bantuan di dalam kotak input"
                            class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-1.5 text-xs text-zinc-900 dark:text-zinc-100"
                        >
                    </div>

                    <div class="sm:col-span-6">
                        <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Keterangan / Petunjuk (Opsional)</label>
                        <input
                            type="text"
                            data-field-input="helper_text"
                            name="custom_fields[{{ $index }}][helper_text]"
                            value="{{ $item['helper_text'] }}"
                            placeholder="Contoh: Maksimal 5 MB format PDF"
                            class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-1.5 text-xs text-zinc-900 dark:text-zinc-100"
                        >
                    </div>

                    <div data-options-wrap class="sm:col-span-12 {{ $showOptions ? '' : 'hidden' }}">
                        <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">
                            Daftar Opsi Pilihan (pisahkan dengan koma atau baris baru)
                        </label>
                        <input
                            type="text"
                            data-field-input="options_text"
                            name="custom_fields[{{ $index }}][options_text]"
                            value="{{ $item['options_text'] }}"
                            placeholder="Contoh: Laki-laki, Perempuan"
                            class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100"
                        >
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div data-builder-empty class="{{ count($normalizedFields) > 0 ? 'hidden' : '' }} rounded-xl border border-dashed border-zinc-300 dark:border-zinc-700 p-6 text-center text-xs text-zinc-500">
        Belum ada inputan custom. Pelamar tetap dapat mengisi data diri standar (Nama, Email, No. HP, Pendidikan, Alamat), atau klik tombol di bawah untuk menambah inputan khusus.
    </div>

    <div>
        <button
            type="button"
            data-add-field
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-dashed border-brand-blue text-brand-blue hover:bg-brand-blueSoft/60 text-xs font-semibold transition-colors cursor-pointer"
        >
            <span>+ Tambah Inputan Custom Baru</span>
        </button>
    </div>
</div>

@once
    <script>
        (function () {
            const initBuilders = () => {
                document.querySelectorAll('[data-field-builder]').forEach((builder) => {
                    if (builder.dataset.initialized === '1') return;
                    builder.dataset.initialized = '1';

                    const list = builder.querySelector('[data-builder-list]');
                    const emptyBox = builder.querySelector('[data-builder-empty]');
                    const fieldTypes = JSON.parse(builder.dataset.fieldTypes || '{}');
                    const defaultTemplate = builder.dataset.defaultTemplate
                        ? JSON.parse(builder.dataset.defaultTemplate)
                        : null;

                    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"]/g, (c) => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                    }[c]));

                    const reindex = () => {
                        const rows = list.querySelectorAll('[data-builder-row]');
                        if (emptyBox) {
                            emptyBox.classList.toggle('hidden', rows.length > 0);
                        }
                        rows.forEach((row, idx) => {
                            const num = row.querySelector('[data-row-number]');
                            if (num) num.textContent = String(idx + 1);

                            row.querySelectorAll('[data-field-input]').forEach((input) => {
                                const key = input.dataset.fieldInput;
                                input.name = `custom_fields[${idx}][${key}]`;
                            });
                        });
                    };

                    const createRow = (data = {}) => {
                        const row = document.createElement('div');
                        row.setAttribute('data-builder-row', '');
                        row.className = 'rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50/60 dark:bg-zinc-800/40 p-4 space-y-3';

                        const type = data.field_type || 'text';
                        const showOptions = type === 'select' || type === 'radio';
                        const optionsText = data.options_text || (Array.isArray(data.options) ? data.options.join(', ') : '');
                        const isRequired = data.is_required !== undefined ? Boolean(data.is_required) : true;

                        const typeOptionsHtml = Object.entries(fieldTypes)
                            .map(([k, v]) => `<option value="${escapeHtml(k)}" ${k === type ? 'selected' : ''}>${escapeHtml(v)}</option>`)
                            .join('');

                        row.innerHTML = `
                            <input type="hidden" data-field-input="id" value="">
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span data-row-number class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-brand-blue text-white text-xs font-bold"></span>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Inputan Pelamar</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" data-move-up class="px-2 py-1 rounded border border-zinc-300 dark:border-zinc-600 text-xs text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 cursor-pointer" title="Geser ke atas">&uarr;</button>
                                    <button type="button" data-move-down class="px-2 py-1 rounded border border-zinc-300 dark:border-zinc-600 text-xs text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700 cursor-pointer" title="Geser ke bawah">&darr;</button>
                                    <button type="button" data-remove-row class="px-2.5 py-1 rounded border border-red-200 dark:border-red-900/50 text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30 cursor-pointer">Hapus</button>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Label / Pertanyaan / Syarat *</label>
                                    <input type="text" data-field-input="label" value="${escapeHtml(data.label || '')}" placeholder="Contoh: Upload CV Terbaru (PDF)" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100">
                                </div>
                                <div class="sm:col-span-4">
                                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Tipe Input</label>
                                    <select data-field-input="field_type" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100">${typeOptionsHtml}</select>
                                </div>
                                <div class="sm:col-span-2 flex items-end pb-2">
                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 dark:text-zinc-300 cursor-pointer">
                                        <input type="checkbox" data-field-input="is_required" value="1" ${isRequired ? 'checked' : ''} class="rounded border-zinc-300 text-brand-blue focus:ring-brand-blue">
                                        <span>Wajib diisi</span>
                                    </label>
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Placeholder (Opsional)</label>
                                    <input type="text" data-field-input="placeholder" value="${escapeHtml(data.placeholder || '')}" placeholder="Contoh teks bantuan di dalam kotak input" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-1.5 text-xs text-zinc-900 dark:text-zinc-100">
                                </div>
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-semibold text-zinc-600 dark:text-zinc-400 mb-1">Keterangan / Petunjuk (Opsional)</label>
                                    <input type="text" data-field-input="helper_text" value="${escapeHtml(data.helper_text || '')}" placeholder="Contoh: Maksimal 5 MB format PDF" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-1.5 text-xs text-zinc-900 dark:text-zinc-100">
                                </div>
                                <div data-options-wrap class="sm:col-span-12 ${showOptions ? '' : 'hidden'}">
                                    <label class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300 mb-1">Daftar Opsi Pilihan (pisahkan dengan koma atau baris baru)</label>
                                    <input type="text" data-field-input="options_text" value="${escapeHtml(optionsText)}" placeholder="Contoh: Laki-laki, Perempuan" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 text-sm text-zinc-900 dark:text-zinc-100">
                                </div>
                            </div>
                        `;

                        return row;
                    };

                    builder.querySelector('[data-add-field]')?.addEventListener('click', () => {
                        const row = createRow({ field_type: 'text', is_required: true });
                        list.appendChild(row);
                        reindex();
                        row.querySelector('[data-field-input="label"]')?.focus();
                    });

                    builder.querySelectorAll('[data-preset]').forEach((btn) => {
                        btn.addEventListener('click', () => {
                            const preset = JSON.parse(btn.dataset.preset || '{}');
                            const row = createRow(preset);
                            list.appendChild(row);
                            reindex();
                        });
                    });

                    builder.querySelector('[data-load-template]')?.addEventListener('click', () => {
                        if (!Array.isArray(defaultTemplate)) return;
                        list.innerHTML = '';
                        defaultTemplate.forEach((item) => list.appendChild(createRow(item)));
                        reindex();
                    });

                    list.addEventListener('change', (e) => {
                        const select = e.target.closest('[data-field-input="field_type"]');
                        if (!select) return;
                        const row = select.closest('[data-builder-row]');
                        const wrap = row?.querySelector('[data-options-wrap]');
                        if (wrap) {
                            wrap.classList.toggle('hidden', !['select', 'radio'].includes(select.value));
                        }
                    });

                    list.addEventListener('click', (e) => {
                        const row = e.target.closest('[data-builder-row]');
                        if (!row) return;

                        if (e.target.closest('[data-remove-row]')) {
                            row.remove();
                            reindex();
                            return;
                        }

                        if (e.target.closest('[data-move-up]')) {
                            const prev = row.previousElementSibling;
                            if (prev) {
                                list.insertBefore(row, prev);
                                reindex();
                            }
                            return;
                        }

                        if (e.target.closest('[data-move-down]')) {
                            const next = row.nextElementSibling;
                            if (next) {
                                list.insertBefore(next, row);
                                reindex();
                            }
                        }
                    });

                    reindex();
                });
            };

            document.addEventListener('DOMContentLoaded', initBuilders);
            document.addEventListener('livewire:navigated', initBuilders);
            if (document.readyState !== 'loading') {
                initBuilders();
            }
        })();
    </script>
@endonce

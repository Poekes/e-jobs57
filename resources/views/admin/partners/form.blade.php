<x-layouts::app :title="($isEdit ? 'Edit' : 'Tambah') . ' Mitra Perusahaan — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-2xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">{{ $isEdit ? 'Edit Mitra Perusahaan' : 'Tambah Mitra Perusahaan' }}</flux:heading>
                <flux:text class="mt-1">Lengkapi nama perusahaan, inisial, dan logo resmi.</flux:text>
            </div>
            <flux:button variant="ghost" icon="arrow-left" :href="route('admin.partners.index')">
                Kembali
            </flux:button>
        </div>

        @if ($errors->any())
            <flux:callout variant="danger" icon="exclamation-circle" heading="Periksa kembali input Anda">
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </flux:callout>
        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
            class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <flux:input
                name="name"
                label="Nama Perusahaan"
                :value="old('name', $partner->name)"
                placeholder="Contoh: PT. Aisin Indonesia"
                required
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:input
                    name="abbr"
                    label="Inisial / Singkatan"
                    :value="old('abbr', $partner->abbr)"
                    placeholder="Contoh: AI"
                    required
                />

                <flux:input
                    type="number"
                    name="sort_order"
                    label="Urutan Tampil"
                    :value="old('sort_order', $partner->sort_order)"
                    min="0"
                />
            </div>

            <div>
                <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">Logo Perusahaan (PNG, JPG, WEBP, SVG)</label>
                @if ($partner->logoUrl())
                    <div class="mb-3 flex items-center gap-4">
                        <div class="w-28 h-16 rounded-lg bg-white border border-zinc-200 p-2 flex items-center justify-center">
                            <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" class="max-h-12 max-w-full object-contain">
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs text-zinc-600 dark:text-zinc-300">
                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-zinc-300">
                            <span>Hapus logo saat ini</span>
                        </label>
                    </div>
                @endif
                <input type="file" name="logo" accept=".png,.jpg,.jpeg,.webp,.svg" class="block w-full text-sm text-zinc-600 dark:text-zinc-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-700 dark:file:text-zinc-200 hover:file:bg-zinc-200">
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-200">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->is_active)) class="rounded border-zinc-300">
                    <span>Tampilkan di halaman publik</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="ghost" :href="route('admin.partners.index')">Batal</flux:button>
                <flux:button variant="primary" type="submit">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Mitra' }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>

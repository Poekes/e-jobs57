<x-layouts::app :title="($isEdit ? 'Edit' : 'Tambah') . ' Foto Galeri — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-2xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">{{ $isEdit ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}</flux:heading>
                <flux:text class="mt-1">Unggah foto dokumentasi dan lengkapi penjelasan singkat yang tampil saat di-hover.</flux:text>
            </div>
            <flux:button variant="ghost" icon="arrow-left" :href="route('admin.galleries.index')">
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
            action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
            class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <flux:input
                name="title"
                label="Judul Dokumentasi"
                :value="old('title', $gallery->title)"
                required
            />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <flux:select name="category" label="Kategori" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $gallery->category) === $category)>{{ $category }}</option>
                    @endforeach
                </flux:select>

                <flux:input
                    type="number"
                    name="sort_order"
                    label="Urutan Tampil"
                    :value="old('sort_order', $gallery->sort_order)"
                    min="0"
                />
            </div>

            <flux:textarea
                name="description"
                label="Penjelasan Singkat (Tampil Saat Hover)"
                rows="3"
                required
            >{{ old('description', $gallery->description) }}</flux:textarea>

            <div>
                <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">
                    File Gambar {{ $isEdit ? '(Kosongkan jika tidak diganti)' : '' }}
                </label>
                @if ($isEdit && $gallery->image_path)
                    <div class="mb-3 w-48 aspect-[4/3] rounded-lg overflow-hidden border border-zinc-200">
                        <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="image" accept=".png,.jpg,.jpeg,.webp,.svg" {{ $isEdit ? '' : 'required' }} class="block w-full text-sm text-zinc-600 dark:text-zinc-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-700 dark:file:text-zinc-200 hover:file:bg-zinc-200">
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-200">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $gallery->is_active)) class="rounded border-zinc-300">
                    <span>Tampilkan di halaman Galeri</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                <flux:button variant="ghost" :href="route('admin.galleries.index')">Batal</flux:button>
                <flux:button variant="primary" type="submit">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Foto' }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>

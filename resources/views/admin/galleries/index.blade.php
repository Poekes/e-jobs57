<x-layouts::app title="Kelola Galeri Kegiatan — E-JOBS57">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Galeri Kegiatan</flux:heading>
                <flux:text class="mt-1">Kelola foto dokumentasi kegiatan yang tampil di halaman Galeri.</flux:text>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('admin.galleries.create')">
                Tambah Foto Galeri
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <form method="GET" action="{{ route('admin.galleries.index') }}" class="flex flex-col sm:flex-row gap-3 max-w-md">
            <flux:select name="category">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                @endforeach
            </flux:select>
            <flux:button type="submit" variant="filled">Filter</flux:button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($galleries as $item)
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] bg-zinc-100 overflow-hidden">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-brand-red">{{ $item->category }}</span>
                                @if (! $item->is_active)
                                    <flux:badge color="zinc" size="sm">Hidden</flux:badge>
                                @endif
                            </div>
                            <h3 class="font-semibold text-sm text-zinc-900 dark:text-white">{{ $item->title }}</h3>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 line-clamp-2">{{ $item->description }}</p>
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700 flex items-center justify-end gap-2">
                        <flux:button size="xs" variant="filled" :href="route('admin.galleries.edit', $item)">Edit</flux:button>
                        <form method="POST" action="{{ route('admin.galleries.destroy', $item) }}" onsubmit="return confirm('Hapus foto ini?');">
                            @csrf
                            @method('DELETE')
                            <flux:button size="xs" variant="danger" type="submit">Hapus</flux:button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="sm:col-span-2 lg:col-span-4 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-10 text-center text-zinc-500">
                    Belum ada foto galeri.
                </div>
            @endforelse
        </div>

        @if ($galleries->hasPages())
            <div>
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
</x-layouts::app>

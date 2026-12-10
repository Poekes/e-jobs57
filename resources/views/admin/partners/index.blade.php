<x-layouts::app title="Kelola Mitra Perusahaan — E-JOBS57">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Mitra Perusahaan</flux:heading>
                <flux:text class="mt-1">Kelola daftar perusahaan mitra dan logo resmi yang ditampilkan di website.</flux:text>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('admin.partners.create')">
                Tambah Mitra
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-6 py-3">Logo</th>
                            <th class="px-6 py-3">Nama Perusahaan</th>
                            <th class="px-6 py-3">Lowongan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($partners as $partner)
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40">
                                <td class="px-6 py-3">
                                    <div class="w-16 h-10 rounded-md bg-white border border-zinc-200 flex items-center justify-center p-1 overflow-hidden">
                                        @if ($partner->logoUrl())
                                            <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" class="max-h-8 max-w-full object-contain">
                                        @else
                                            <span class="font-bold text-xs text-zinc-600">{{ $partner->abbr }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $partner->name }}</div>
                                    <div class="text-xs text-zinc-500">Inisial: {{ $partner->abbr }} &bull; Urutan: {{ $partner->sort_order }}</div>
                                </td>
                                <td class="px-6 py-3 text-zinc-600 dark:text-zinc-300">
                                    {{ $partner->job_listings_count }} lowongan
                                </td>
                                <td class="px-6 py-3">
                                    @if ($partner->is_active)
                                        <flux:badge color="emerald" size="sm">Aktif</flux:badge>
                                    @else
                                        <flux:badge color="zinc" size="sm">Nonaktif</flux:badge>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <flux:button size="xs" variant="filled" :href="route('admin.partners.edit', $partner)">
                                            Edit
                                        </flux:button>
                                        <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" onsubmit="return confirm('Hapus mitra ini? Semua lowongan terkait akan ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <flux:button size="xs" variant="danger" type="submit">
                                                Hapus
                                            </flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada mitra perusahaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($partners->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $partners->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

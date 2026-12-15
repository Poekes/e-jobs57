<x-layouts::app title="Kelola Lowongan Kerja — E-JOBS57">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Lowongan Kerja</flux:heading>
                <flux:text class="mt-1">Kelola daftar lowongan kerja, deskripsi, tombol pendaftaran, dan status penerimaan.</flux:text>
            </div>
            <flux:button variant="primary" icon="plus" :href="route('admin.jobs.create')">
                Tambah Lowongan
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('admin.jobs.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <flux:input name="q" value="{{ $search }}" placeholder="Cari posisi, lokasi, atau perusahaan mitra..." icon="magnifying-glass" />
            </div>
            <div class="w-full sm:w-48">
                <flux:select name="status">
                    <option value="">Semua Status</option>
                    <option value="Dibuka" @selected($status === 'Dibuka')>Dibuka</option>
                    <option value="Ditutup" @selected($status === 'Ditutup')>Ditutup</option>
                </flux:select>
            </div>
            <div class="flex gap-2">
                <flux:button type="submit" variant="filled">Filter</flux:button>
                @if ($search !== '' || $status !== '')
                    <flux:button variant="ghost" :href="route('admin.jobs.index')">Reset</flux:button>
                @endif
            </div>
        </form>

        <!-- Jobs Table -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-6 py-3">Posisi &amp; Mitra</th>
                            <th class="px-6 py-3">Lokasi &amp; Pendidikan</th>
                            <th class="px-6 py-3">Deadline</th>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3">Kunjungan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($jobs as $job)
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $job->title }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $job->partner?->name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                    <div>{{ $job->location }}</div>
                                    <div class="text-xs text-zinc-500">{{ $job->education_text }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                    {{ $job->formattedDeadline() }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.applications.index', ['job_id' => $job->id]) }}" class="inline-flex items-center gap-1 rounded-full bg-brand-blueSoft px-2.5 py-1 text-xs font-bold text-brand-blue hover:bg-brand-blue hover:text-white transition-colors">
                                        {{ $job->applications_count ?? 0 }} pelamar
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 font-semibold text-brand-blue dark:text-blue-400">
                                        {{ number_format($job->views_count ?? 0) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($job->status === 'Dibuka')
                                        <flux:badge color="emerald" size="sm">Dibuka</flux:badge>
                                    @else
                                        <flux:badge color="zinc" size="sm">Ditutup</flux:badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <flux:button size="xs" variant="outline" icon="chart-bar" :href="route('admin.jobs.stats', $job)">
                                            Stats
                                        </flux:button>
                                        <flux:button size="xs" variant="ghost" :href="route('lowongan.show', $job->slug)" target="_blank">
                                            Lihat
                                        </flux:button>
                                        <flux:button size="xs" variant="filled" :href="route('admin.jobs.edit', $job)">
                                            Edit
                                        </flux:button>
                                        <form method="POST" action="{{ route('admin.jobs.destroy', $job) }}" onsubmit="return confirm('Hapus lowongan ini?');">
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
                                <td colspan="7" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada lowongan kerja yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($jobs->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $jobs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

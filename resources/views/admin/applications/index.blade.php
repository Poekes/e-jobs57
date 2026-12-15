<x-layouts::app title="Lamaran Masuk & Pelamar — E-JOBS57">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Lamaran Masuk &amp; Pelamar</flux:heading>
                <flux:text class="mt-1">Periksa data pelamar, kelengkapan berkas, jawaban custom inputan, dan perbarui status seleksi.</flux:text>
            </div>
            <div class="flex items-center gap-2">
                <flux:button
                    variant="outline"
                    icon="arrow-down-tray"
                    :href="route('admin.applications.export', request()->query())"
                >
                    Export CSV
                </flux:button>
                <flux:button variant="filled" icon="adjustments-horizontal" :href="route('admin.application-template.edit')">
                    Template Input
                </flux:button>
            </div>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <!-- Status Summary Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total</p>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Menunggu</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['waiting'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Diproses</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['processing'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Interview</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['interview'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Diterima</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['accepted'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-red-600">Ditolak</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="{{ route('admin.applications.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-4">
                <flux:input name="q" value="{{ $search }}" placeholder="Cari nama, email, HP, atau kode lamaran..." icon="magnifying-glass" />
            </div>
            <div class="sm:col-span-4">
                <flux:select name="job_id">
                    <option value="">Semua Lowongan</option>
                    @foreach ($jobs as $job)
                        <option value="{{ $job->id }}" @selected($jobId === (string) $job->id)>
                            {{ $job->title }} ({{ $job->partner?->abbr ?? $job->partner?->name }})
                        </option>
                    @endforeach
                </flux:select>
            </div>
            <div class="sm:col-span-2">
                <flux:select name="status">
                    <option value="">Semua Status</option>
                    @foreach (\App\Models\JobApplication::STATUSES as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </flux:select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <flux:button type="submit" variant="filled" class="flex-1">Filter</flux:button>
                @if ($search !== '' || $jobId !== '' || $status !== '')
                    <flux:button variant="ghost" :href="route('admin.applications.index')">Reset</flux:button>
                @endif
            </div>
        </form>

        <!-- Applications Table -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3">Lowongan &amp; Mitra</th>
                            <th class="px-6 py-3">Kode &amp; Tanggal</th>
                            <th class="px-6 py-3">Inputan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($applications as $app)
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $app->applicant_name }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $app->applicant_email }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $app->applicant_phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $app->jobListing?->title ?? '-' }}</div>
                                    <div class="text-xs text-zinc-500 dark:text-zinc-400">{{ $app->jobListing?->partner?->name ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                    <div class="font-mono text-xs font-semibold">{{ $app->application_code }}</div>
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $app->created_at?->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs text-zinc-600 dark:text-zinc-300">
                                    {{ $app->answers_count ?? 0 }} isian
                                </td>
                                <td class="px-6 py-4">
                                    <flux:badge :color="$app->statusBadgeColor()" size="sm">{{ $app->status }}</flux:badge>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <flux:button size="xs" variant="primary" :href="route('admin.applications.show', $app)">
                                            Cek Pelamar
                                        </flux:button>
                                        <form method="POST" action="{{ route('admin.applications.destroy', $app) }}" onsubmit="return confirm('Hapus lamaran ini beserta berkasnya?');">
                                            @csrf
                                            @method('DELETE')
                                            <flux:button size="xs" variant="danger" type="submit">Hapus</flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada lamaran yang masuk sesuai filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($applications->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

<x-layouts::app :title="'Statistik ' . $job->title . ' — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-5xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 mb-1">
                    @if ($job->status === 'Dibuka')
                        <flux:badge color="emerald" size="sm">Dibuka</flux:badge>
                    @else
                        <flux:badge color="zinc" size="sm">Ditutup</flux:badge>
                    @endif
                    <span class="text-xs font-semibold text-brand-blue">{{ $job->partner?->name ?? '-' }}</span>
                </div>
                <flux:heading size="xl">Statistik Pengunjung: {{ $job->title }}</flux:heading>
                <flux:text class="mt-1">Dihitung 1 kali per hari per pengunjung pada halaman detail lowongan ini.</flux:text>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <flux:button variant="outline" icon="arrow-top-right-on-square" :href="route('lowongan.show', $job->slug)" target="_blank">
                    Lihat Halaman
                </flux:button>
                <flux:button variant="ghost" icon="arrow-left" :href="route('admin.jobs.index')">
                    Kembali
                </flux:button>
            </div>
        </div>

        <!-- Summary KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <flux:text class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider truncate">Pengunjung Hari Ini</flux:text>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-brand-blue dark:text-blue-400">{{ number_format($todayVisits) }}</span>
                    <flux:badge color="blue" size="sm" class="hidden sm:inline-flex">Hari Ini</flux:badge>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <flux:text class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider truncate">7 Hari Terakhir</flux:text>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($last7DaysVisits) }}</span>
                    <flux:badge color="emerald" size="sm" class="hidden sm:inline-flex">7 Hari</flux:badge>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <flux:text class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider truncate">30 Hari Terakhir</flux:text>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">{{ number_format($last30DaysVisits) }}</span>
                    <flux:badge color="amber" size="sm" class="hidden sm:inline-flex">30 Hari</flux:badge>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <flux:text class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider truncate">Total Sepanjang Waktu</flux:text>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-brand-red dark:text-red-400">{{ number_format($job->views_count ?? 0) }}</span>
                    <flux:badge color="red" size="sm" class="hidden sm:inline-flex">Total</flux:badge>
                </div>
            </div>
        </div>

        <!-- Daily Line Chart -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-zinc-200 dark:border-zinc-700">
                <flux:heading size="lg">Grafik Pengunjung Harian (30 Hari Terakhir)</flux:heading>
                <flux:text class="text-xs sm:text-sm">Tren pengunjung unik harian yang membuka halaman detail lowongan ini.</flux:text>
            </div>
            <div class="p-4 sm:p-6">
                <div class="h-52 sm:h-72 w-full">
                    <canvas
                        data-ejobs-chart="line"
                        data-chart-labels='@json($jobChart["labels"] ?? [])'
                        data-chart-values='@json($jobChart["values"] ?? [])'
                    ></canvas>
                </div>
            </div>
        </div>

        <!-- Daily Table (Active Days) -->
        @if ($dailyStats->isNotEmpty())
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
                <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-700">
                    <flux:heading size="lg">Rincian Tanggal Kunjungan</flux:heading>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                            <tr>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3 text-right">Pengunjung Unik Harian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                            @foreach ($dailyStats as $row)
                                <tr>
                                    <td class="px-6 py-3 font-medium text-zinc-900 dark:text-white">
                                        {{ $row->stat_date->locale('id')->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="px-6 py-3 text-right font-semibold text-brand-blue dark:text-blue-400">
                                        {{ number_format($row->visits) }} pengunjung
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>

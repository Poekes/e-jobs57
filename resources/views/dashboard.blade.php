<x-layouts::app title="Dashboard Admin — E-JOBS57">
    <div class="flex h-full w-full flex-1 flex-col gap-4 sm:gap-6">
        <!-- Header -->
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <flux:heading size="xl" class="truncate">Dashboard Admin</flux:heading>
                <flux:text class="mt-0.5 text-xs sm:text-sm hidden sm:block">
                    Ringkasan data lowongan, mitra, galeri, dan grafik statistik pengunjung E-JOBS57.
                </flux:text>
            </div>
            <flux:button variant="primary" size="sm" icon="plus" :href="route('admin.jobs.create')" class="shrink-0">
                <span class="hidden sm:inline">Tambah Lowongan</span>
                <span class="sm:hidden">Lowongan</span>
            </flux:button>
        </div>

        <!-- Compact Stats Cards: 2x3 on mobile, 3x2 on tablet, 6x1 on xl -->
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-2.5 sm:gap-4">
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Hari Ini</span>
                    <flux:badge color="blue" size="sm" class="hidden sm:inline-flex">Harian</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-brand-blue dark:text-blue-400">{{ number_format($stats['today_visitors'] ?? 0) }}</span>
                    <span class="text-[11px] text-zinc-400 sm:hidden">orang</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Total Pengunjung</span>
                    <flux:badge color="red" size="sm" class="hidden sm:inline-flex">Global</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-brand-red dark:text-red-400">{{ number_format($stats['total_visitors'] ?? 0) }}</span>
                    <span class="text-[11px] text-zinc-400 sm:hidden">total</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Loker Dibuka</span>
                    <flux:badge color="emerald" size="sm" class="hidden sm:inline-flex">Aktif</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['open_jobs'] ?? 0 }}</span>
                    <span class="text-[11px] text-emerald-600/80 sm:hidden">aktif</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Loker Ditutup</span>
                    <flux:badge color="zinc" size="sm" class="hidden sm:inline-flex">Arsip</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-zinc-700 dark:text-zinc-200">{{ $stats['closed_jobs'] ?? 0 }}</span>
                    <span class="text-[11px] text-zinc-400 sm:hidden">tutup</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Mitra PT</span>
                    <flux:badge color="blue" size="sm" class="hidden sm:inline-flex">Mitra</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['partners'] ?? 0 }}</span>
                    <span class="text-[11px] text-zinc-400 sm:hidden">mitra</span>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-3.5 sm:p-5">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400 truncate">Foto Galeri</span>
                    <flux:badge color="amber" size="sm" class="hidden sm:inline-flex">Publik</flux:badge>
                </div>
                <div class="mt-1.5 sm:mt-2 flex items-baseline justify-between gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white">{{ $stats['galleries'] ?? 0 }}</span>
                    <span class="text-[11px] text-zinc-400 sm:hidden">foto</span>
                </div>
            </div>
        </div>

        <!-- Pelamar & Lamaran Quick Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <a href="{{ route('admin.applications.index', ['status' => 'Menunggu']) }}" class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 hover:border-brand-red transition-colors flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Lamaran Menunggu Review</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_applications'] ?? 0 }}</p>
                </div>
                <flux:badge color="amber" size="sm">Cek Sekarang</flux:badge>
            </a>
            <a href="{{ route('admin.applications.index') }}" class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 hover:border-brand-blue transition-colors flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Lamaran Masuk</p>
                    <p class="text-2xl font-bold text-brand-blue dark:text-blue-400 mt-1">{{ $stats['total_applications'] ?? 0 }}</p>
                </div>
                <flux:badge color="blue" size="sm">Semua</flux:badge>
            </a>
            <a href="{{ route('admin.applicants.index') }}" class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-4 hover:border-brand-blue transition-colors flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Akun Pelamar Terdaftar</p>
                    <p class="text-2xl font-bold text-zinc-900 dark:text-white mt-1">{{ $stats['total_applicants'] ?? 0 }}</p>
                </div>
                <flux:badge color="zinc" size="sm">Pelamar</flux:badge>
            </a>
        </div>

        <!-- Charts Section: Tabbed on Mobile (< lg), Side-by-Side on Desktop (lg+) -->
        <div x-data="{ chartTab: 'global' }" class="space-y-3">
            <!-- Mobile Chart Switcher -->
            <div class="grid grid-cols-2 gap-1.5 rounded-xl bg-zinc-200/70 dark:bg-zinc-800 p-1 lg:hidden">
                <button
                    type="button"
                    @click="chartTab = 'global'; $nextTick(() => window.dispatchEvent(new Event('resize')))"
                    :class="chartTab === 'global'
                        ? 'bg-white dark:bg-zinc-900 text-brand-blue dark:text-white shadow-xs font-semibold'
                        : 'text-zinc-600 dark:text-zinc-400 font-medium'"
                    class="rounded-lg py-2 px-3 text-xs transition-all text-center"
                >
                    Pengunjung Global
                </button>
                <button
                    type="button"
                    @click="chartTab = 'top'; $nextTick(() => window.dispatchEvent(new Event('resize')))"
                    :class="chartTab === 'top'
                        ? 'bg-white dark:bg-zinc-900 text-brand-blue dark:text-white shadow-xs font-semibold'
                        : 'text-zinc-600 dark:text-zinc-400 font-medium'"
                    class="rounded-lg py-2 px-3 text-xs transition-all text-center"
                >
                    Top 5 Lowongan
                </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
                <!-- Global Daily Line Chart -->
                <div
                    :class="chartTab === 'global' ? 'block' : 'hidden lg:block'"
                    class="lg:col-span-7 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden"
                >
                    <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-zinc-200 dark:border-zinc-700">
                        <flux:heading size="lg" class="text-sm sm:text-base">Grafik Pengunjung Website Global (14 Hari Terakhir)</flux:heading>
                        <flux:text class="text-xs sm:text-sm">Dihitung 1 kali per hari per pengunjung pada halaman publik.</flux:text>
                    </div>
                    <div class="p-4 sm:p-6">
                        <div class="h-52 sm:h-64 w-full">
                            <canvas
                                data-ejobs-chart="line"
                                data-chart-labels='@json($globalChart["labels"] ?? [])'
                                data-chart-values='@json($globalChart["values"] ?? [])'
                            ></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top 5 Jobs Horizontal Bar Chart -->
                <div
                    :class="chartTab === 'top' ? 'block' : 'hidden lg:block'"
                    class="lg:col-span-5 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden"
                >
                    <div class="px-4 py-3 sm:px-6 sm:py-4 border-b border-zinc-200 dark:border-zinc-700">
                        <flux:heading size="lg" class="text-sm sm:text-base">Lowongan Paling Banyak Dilihat</flux:heading>
                        <flux:text class="text-xs sm:text-sm">5 posisi dengan kunjungan unik harian tertinggi.</flux:text>
                    </div>
                    <div class="p-4 sm:p-6">
                        @if (count($topJobsChart['labels'] ?? []) > 0)
                            <div class="h-52 sm:h-64 w-full">
                                <canvas
                                    data-ejobs-chart="bar-horizontal"
                                    data-chart-labels='@json($topJobsChart["labels"] ?? [])'
                                    data-chart-values='@json($topJobsChart["values"] ?? [])'
                                ></canvas>
                            </div>
                        @else
                            <div class="h-52 sm:h-64 flex items-center justify-center text-sm text-zinc-500">
                                Belum ada data lowongan.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-700 flex items-center justify-between gap-4">
                <div>
                    <flux:heading size="lg" class="text-sm sm:text-base">Lamaran Masuk Terbaru</flux:heading>
                    <flux:text class="text-xs">Daftar pelamar terakhir yang mendaftar melalui website.</flux:text>
                </div>
                <flux:button size="xs" variant="outline" :href="route('admin.applications.index')">
                    Lihat Semua
                </flux:button>
            </div>
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($recentApplications ?? [] as $app)
                    <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-sm text-zinc-900 dark:text-white">{{ $app->applicant_name }}</span>
                                <flux:badge :color="$app->statusBadgeColor()" size="sm">{{ $app->status }}</flux:badge>
                            </div>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                {{ $app->jobListing?->title ?? '-' }} &bull; {{ $app->jobListing?->partner?->name ?? '-' }} &bull; {{ $app->created_at?->diffForHumans() }}
                            </p>
                        </div>
                        <flux:button size="xs" variant="filled" :href="route('admin.applications.show', $app)">
                            Cek Pelamar
                        </flux:button>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-zinc-500">
                        Belum ada lamaran masuk dari pelamar.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts::app>

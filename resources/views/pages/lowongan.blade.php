@extends('layouts.public')

@section('title', 'Lowongan Kerja Resmi — E-JOBS57 Bumiayu')
@section('page_id', 'lowongan')

@section('content')
    <main id="page-lowongan" class="page-view flex-1 bg-slate-50">
        <!-- Page Header & Breadcrumb -->
        <section class="bg-white border-b border-slate-200 pt-8 pb-12 sm:pt-12 sm:pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Navigasi -->
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-slate-500 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-brand-blue font-medium transition-colors">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-slate-900 font-semibold">Lowongan Kerja</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">
                            Lowongan Kerja Resmi <span class="text-brand-blue">E-JOBS</span><span class="text-brand-red">57</span>
                        </h1>
                        <div class="section-accent-line"></div>
                        <p class="text-slate-600 mt-4">
                            Pusat informasi rekrutmen resmi perusahaan mitra industri nasional.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-heading text-sm font-semibold transition-colors">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Toolbar Pencarian, Filter & Daftar Lowongan -->
        <section class="py-10 sm:py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Filter & Search Box -->
                <div class="bg-white rounded-lg border border-slate-200 p-5 sm:p-6 mb-8">
                    <!-- Status Underline Tabs -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4 mb-5">
                        <div class="flex items-center gap-6 overflow-x-auto" id="job-status-tabs">
                            <button type="button" data-status="all" class="job-status-tab whitespace-nowrap pb-2 font-heading text-sm font-bold text-brand-blue border-b-2 border-brand-red transition-colors">Semua</button>
                            <button type="button" data-status="Dibuka" class="job-status-tab whitespace-nowrap pb-2 font-heading text-sm font-semibold text-slate-600 hover:text-brand-blue border-b-2 border-transparent transition-colors">Dibuka</button>
                            <button type="button" data-status="Ditutup" class="job-status-tab whitespace-nowrap pb-2 font-heading text-sm font-semibold text-slate-600 hover:text-brand-blue border-b-2 border-transparent transition-colors">Ditutup</button>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4 text-sm">
                            <span class="text-slate-600">Menampilkan <strong id="job-count" class="text-slate-900">0</strong> lowongan</span>
                            <button type="button" id="reset-job-filter" class="font-heading text-xs font-bold text-brand-red hover:underline">
                                Reset Filter
                            </button>
                        </div>
                    </div>

                    <!-- Search & Dropdown Filters -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <div class="md:col-span-5 relative">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="text" id="job-search" placeholder="Cari posisi, perusahaan, lokasi, atau kualifikasi..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue">
                        </div>
                        <div class="md:col-span-4">
                            <select id="job-company-filter" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue">
                                <option value="all">Semua Perusahaan Mitra ({{ count($partners) }} Mitra)</option>
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <select id="job-education-filter" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue">
                                <option value="all">Semua Pendidikan</option>
                                <option value="SMA/SMK">SMA/SMK</option>
                                <option value="D3">D3</option>
                                <option value="S1">S1</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Jobs Grid (6 per page) -->
                <div id="jobs-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Injected by JS -->
                </div>

                <!-- Empty State -->
                <div id="jobs-empty" class="hidden text-center py-14 bg-white rounded-lg border border-slate-200">
                    <h3 class="font-heading font-bold text-slate-800 text-lg">Lowongan pekerjaan tidak ditemukan</h3>
                    <p class="text-sm text-slate-600 mt-1">Silakan ubah kata kunci pencarian atau pilih filter lainnya.</p>
                    <button type="button" id="empty-reset-job-filter" class="mt-4 px-5 py-2.5 rounded-lg bg-brand-blue text-white font-heading text-sm font-semibold hover:bg-brand-blueDark transition-colors">
                        Tampilkan Semua Lowongan
                    </button>
                </div>

                <!-- Pagination Controls -->
                <div id="jobs-pagination" class="mt-10 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white px-5 py-4 rounded-lg border border-slate-200">
                    <p id="pagination-info" class="text-sm text-slate-600">Halaman 1 dari 2</p>
                    <div id="pagination-buttons" class="flex items-center gap-2">
                        <!-- Injected by JS -->
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        window.__EJOBS_DATA__ = @json(['partners' => $partners, 'jobs' => $jobs]);
    </script>
@endpush

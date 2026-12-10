@extends('layouts.public')

@section('title', 'Galeri Kegiatan — E-JOBS57 Bumiayu')
@section('page_id', 'galeri')

@section('content')
    <main id="page-galeri" class="page-view flex-1 bg-slate-50">
        <!-- Page Header & Breadcrumb -->
        <section class="bg-white border-b border-slate-200 pt-8 pb-12 sm:pt-12 sm:pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-slate-500 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-brand-blue font-medium transition-colors">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-slate-900 font-semibold">Galeri</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">
                            Galeri Kegiatan <span class="text-brand-blue">E-JOBS</span><span class="text-brand-red">57</span>
                        </h1>
                        <div class="section-accent-line"></div>
                        <p class="text-slate-600 mt-4">
                            Dokumentasi aktivitas rekrutmen, penandatanganan kerja sama perusahaan, dan pembekalan pencari kerja di E-JOBS57.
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

        <!-- Gallery Content -->
        <section class="py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Underline Filter Tabs -->
                <div id="gallery-tabs" class="flex items-center gap-6 overflow-x-auto border-b border-slate-200 mb-8 pb-px">
                    <button type="button" data-category="Semua" class="gallery-tab whitespace-nowrap pb-3 font-heading text-sm font-bold text-brand-blue border-b-2 border-brand-red transition-colors">Semua</button>
                    @foreach ($categories as $category)
                        <button type="button" data-category="{{ $category }}" class="gallery-tab whitespace-nowrap pb-3 font-heading text-sm font-semibold text-slate-600 hover:text-brand-blue border-b-2 border-transparent transition-colors">{{ $category }}</button>
                    @endforeach
                </div>

                <!-- Gallery Grid -->
                <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Injected by JS -->
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        window.__EJOBS_DATA__ = @json(['galleries' => $galleries]);
    </script>
@endpush

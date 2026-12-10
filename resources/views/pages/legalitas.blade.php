@extends('layouts.public')

@section('title', 'Legalitas Perusahaan — E-JOBS57 Bumiayu')
@section('page_id', 'legalitas')

@php
    $docPath = $siteSettings['legal_document_path'] ?? '';
    $docUrl = \App\Models\SiteSetting::resolveDocumentUrl($docPath);
    $isPdf = $docUrl !== null && str_ends_with(strtolower($docPath), '.pdf');
@endphp

@section('content')
    <main id="page-legalitas" class="page-view flex-1 bg-slate-50">
        <!-- Page Header & Breadcrumb -->
        <section class="bg-white border-b border-slate-200 pt-8 pb-10 sm:pt-12 sm:pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-slate-500 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-brand-blue font-medium transition-colors">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-slate-900 font-semibold">Legalitas</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <h1 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">
                            Legalitas <span class="text-brand-blue">E-JOBS</span><span class="text-brand-red">57</span>
                        </h1>
                        <div class="section-accent-line"></div>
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

        <!-- Document Viewer -->
        <section class="py-10 sm:py-14">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($docUrl && $isPdf)
                    <div class="bg-white rounded-xl p-3 sm:p-5 border border-slate-200 shadow-sm space-y-4">
                        <iframe
                            src="{{ $docUrl }}"
                            title="Surat Legalitas E-JOBS57"
                            class="w-full h-[78vh] min-h-[560px] rounded-lg border border-slate-200 bg-slate-100"
                        ></iframe>
                        <div class="flex justify-center">
                            <a href="{{ $docUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading text-sm font-semibold transition-colors">
                                <i data-lucide="external-link" class="w-4 h-4"></i>
                                <span>Buka / Unduh Dokumen PDF</span>
                            </a>
                        </div>
                    </div>
                @elseif ($docUrl)
                    <div class="bg-white rounded-xl p-3 sm:p-5 border border-slate-200 shadow-sm">
                        <img src="{{ $docUrl }}" alt="Surat Legalitas E-JOBS57" class="w-full h-auto rounded-lg">
                    </div>
                @else
                    <div class="bg-white rounded-xl p-10 border border-slate-200 text-center text-slate-500 text-sm">
                        Dokumen surat legalitas belum diunggah.
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

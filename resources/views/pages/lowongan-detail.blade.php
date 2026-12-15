@extends('layouts.public')

@section('title', $job['title'] . ' — ' . $job['company'] . ' | E-JOBS57')
@section('meta_description', 'Lowongan kerja ' . $job['title'] . ' di ' . $job['company'] . ' (' . $job['location'] . '). Informasi resmi melalui E-JOBS57 Bumiayu.')
@section('page_id', 'lowongan')

@php
    $isOpen = $job['status'] === 'Dibuka';
@endphp

@section('content')
    <main id="page-lowongan-detail" data-job-id="{{ $job['id'] }}" class="page-view flex-1 bg-slate-50">
        <!-- Header & Breadcrumb -->
        <section class="bg-white border-b border-slate-200 pt-8 pb-10 sm:pt-10 sm:pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-brand-blue font-medium transition-colors">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="{{ route('lowongan') }}" class="hover:text-brand-blue font-medium transition-colors">Lowongan Kerja</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-slate-900 font-semibold">{{ $job['title'] }}</span>
                </nav>

                <div class="flex items-start gap-4 sm:gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center p-2.5 shrink-0">
                        @if ($job['companyLogo'])
                            <img src="{{ $job['companyLogo'] }}" alt="Logo {{ $job['company'] }}" class="max-h-12 sm:max-h-14 max-w-full w-auto object-contain">
                        @else
                            <span class="font-heading font-extrabold text-brand-blue text-base sm:text-lg">{{ $job['companyAbbr'] }}</span>
                        @endif
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2.5 mb-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-blueSoft text-brand-blue font-heading text-xs font-semibold">
                                {{ $job['educationLevel'] }}
                            </span>
                        </div>

                        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                            {{ $job['title'] }}
                        </h1>
                        <p class="font-heading text-base sm:text-lg font-semibold text-brand-blue mt-1">
                            {{ $job['company'] }}
                        </p>
                    </div>
                </div>

                <!-- Highlight Info Strip -->
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Lokasi Penempatan</span>
                            <span class="font-heading font-bold text-slate-900 text-sm sm:text-base">{{ $job['location'] }}</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0">
                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Minimal Pendidikan</span>
                            <span class="font-heading font-bold text-slate-900 text-sm sm:text-base">{{ $job['educationText'] }}</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-lg bg-brand-redSoft text-brand-red flex items-center justify-center shrink-0">
                            <i data-lucide="calendar" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Batas Pendaftaran</span>
                            <span class="font-heading font-bold text-brand-red text-sm sm:text-base">{{ $job['deadline'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Detail Body & Sidebar -->
        <section class="py-10 sm:py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Main Content -->
                    <div class="lg:col-span-8 space-y-6">
                        <!-- Deskripsi Pekerjaan -->
                        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
                            <h2 class="font-heading text-xl font-bold text-slate-900">Deskripsi Pekerjaan</h2>
                            <div class="section-accent-line mb-5"></div>
                            <div class="job-description-content text-slate-700 leading-relaxed text-base">
                                {!! \App\Support\HtmlSanitizer::clean($job['description']) !!}
                            </div>
                        </div>

                        <!-- Rincian Kualifikasi -->
                        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
                            <h2 class="font-heading text-xl font-bold text-slate-900">Rincian Kualifikasi</h2>
                            <div class="section-accent-line mb-5"></div>
                            <ul class="space-y-3">
                                @foreach ($job['qualifications'] as $qual)
                                    <li class="flex items-start gap-3 text-slate-700 text-sm sm:text-base">
                                        <span class="w-5 h-5 rounded-full bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0 mt-0.5">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        </span>
                                        <span>{{ $qual }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Kelengkapan Berkas Lamaran -->
                        <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
                            <h2 class="font-heading text-xl font-bold text-slate-900">Kelengkapan Berkas Lamaran</h2>
                            <div class="section-accent-line mb-5"></div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($job['documents'] as $doc)
                                    <div class="flex items-start gap-3 p-3.5 rounded-lg bg-brand-blueSoft/60 border border-brand-blue/15 text-sm text-slate-700">
                                        <i data-lucide="file-check-2" class="w-4 h-4 text-brand-blue shrink-0 mt-0.5"></i>
                                        <span>{{ $doc }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                        <!-- Summary & Apply Card -->
                        <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs space-y-5">
                            <div>
                                <h2 class="font-heading text-lg font-bold text-slate-900">Ringkasan &amp; Pendaftaran</h2>
                                <p class="text-sm text-slate-600 mt-1">
                                    Informasi resmi lowongan kerja mitra E-JOBS57 Bumiayu.
                                </p>
                            </div>

                            @if (session('error'))
                                <div class="rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs font-medium text-red-700">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="bg-slate-50 rounded-lg p-4 border border-slate-200 space-y-2.5 text-sm">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Status</span>
                                    <span class="font-heading font-bold {{ $isOpen ? 'text-emerald-700' : 'text-slate-500' }}">
                                        {{ $job['status'] }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Batas Akhir</span>
                                    <span class="font-semibold text-brand-red">{{ $job['deadline'] }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">Pendidikan</span>
                                    <span class="font-semibold text-slate-900">{{ $job['educationLevel'] }}</span>
                                </div>
                            </div>

                            @if ($isOpen && $job['acceptsOnlineApplications'])
                                @if ($existingApplication)
                                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Lamaran Terkirim</span>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $existingApplication->statusPublicBadgeClasses() }}">
                                                {{ $existingApplication->status }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-emerald-800">
                                            Kode Lamaran: <strong>{{ $existingApplication->application_code }}</strong>
                                        </p>
                                        <a href="{{ route('pelamar.applications.show', $existingApplication) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-heading font-bold text-xs transition-colors">
                                            <i data-lucide="file-check" class="w-4 h-4"></i>
                                            <span>Lihat Status Lamaran Saya</span>
                                        </a>
                                    </div>
                                @elseif (auth()->user()?->isApplicant())
                                    <div class="space-y-2.5">
                                        <a href="{{ route('pelamar.apply.create', $job['slug']) }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading font-bold text-sm shadow-xs transition-colors">
                                            <i data-lucide="send" class="w-4 h-4"></i>
                                            <span>Lamar Posisi Ini Sekarang</span>
                                        </a>
                                        @if ($job['applicationFieldsCount'] > 0)
                                            <p class="text-xs text-slate-500 text-center">
                                                Memiliki {{ $job['applicationFieldsCount'] }} syarat/inputan khusus dari admin.
                                            </p>
                                        @endif
                                    </div>
                                @elseif (auth()->user()?->isAdmin())
                                    <a href="{{ route('admin.jobs.edit', $job['id']) }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading font-semibold text-sm transition-colors">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                        <span>Kelola Lowongan di Admin</span>
                                    </a>
                                @else
                                    <div class="rounded-xl bg-brand-blueSoft/70 border border-brand-blue/15 p-4 space-y-3">
                                        <p class="text-xs text-slate-700 leading-relaxed">
                                            Untuk melamar posisi ini langsung melalui website, silakan masuk atau daftar akun pelamar terlebih dahulu.
                                        </p>
                                        <a href="{{ route('pelamar.login', ['redirect' => route('pelamar.apply.create', $job['slug'], false)]) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading font-bold text-sm transition-colors">
                                            <i data-lucide="log-in" class="w-4 h-4"></i>
                                            <span>Masuk &amp; Lamar</span>
                                        </a>
                                        <a href="{{ route('pelamar.register', ['redirect' => route('pelamar.apply.create', $job['slug'], false)]) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-white border border-brand-blue text-brand-blue hover:bg-brand-blue hover:text-white font-heading font-semibold text-xs transition-colors">
                                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                                            <span>Belum Punya Akun? Daftar Pelamar</span>
                                        </a>
                                    </div>
                                @endif
                            @elseif (! $isOpen)
                                <div class="rounded-lg bg-slate-100 border border-slate-200 p-3.5 text-center text-xs font-semibold text-slate-600">
                                    Pendaftaran untuk lowongan ini sudah ditutup.
                                </div>
                            @endif

                            <div>
                                <a href="{{ route('lowongan') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-heading font-semibold text-sm transition-colors">
                                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                    <span>Kembali ke Daftar Lowongan</span>
                                </a>
                            </div>
                        </div>

                        <!-- Lowongan Lainnya -->
                        @if (count($relatedJobs) > 0)
                            <div class="bg-white rounded-xl p-6 border border-slate-200 space-y-4">
                                <h3 class="font-heading text-base font-bold text-slate-900">Lowongan Terbuka Lainnya</h3>
                                <div class="space-y-3">
                                    @foreach ($relatedJobs as $other)
                                        <a href="{{ route('lowongan.show', $other['slug']) }}" class="block p-3.5 rounded-lg border border-slate-200 hover:border-brand-blue hover:bg-slate-50/70 transition-colors">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center p-1.5 shrink-0">
                                                    @if ($other['companyLogo'])
                                                        <img src="{{ $other['companyLogo'] }}" alt="Logo {{ $other['company'] }}" class="max-h-7 max-w-full w-auto object-contain">
                                                    @else
                                                        <span class="font-heading font-extrabold text-brand-blue text-xs">{{ $other['companyAbbr'] }}</span>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <h4 class="font-heading font-bold text-slate-900 text-sm truncate">{{ $other['title'] }}</h4>
                                                    <p class="text-xs font-semibold text-brand-blue truncate">{{ $other['company'] }}</p>
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $other['location'] }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </section>
    </main>
@endsection

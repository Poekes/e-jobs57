@extends('layouts.public')

@section('title', 'Dashboard Pelamar — E-JOBS57 Bumiayu')
@section('page_id', 'pelamar-dashboard')

@section('content')
    <main class="flex-1 bg-slate-50 pb-14">
        @include('pages.pelamar._portal-nav')

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $completeness = $profile->completenessPercentage();
            @endphp
            @if ($completeness < 100)
                <div class="rounded-xl bg-brand-blueSoft border border-brand-blue/20 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="font-heading font-bold text-slate-900 text-sm sm:text-base">
                            Kelengkapan Biodata Anda: {{ $completeness }}%
                        </p>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                            Lengkapi NIK, alamat, pendidikan, dan CV default agar proses melamar lowongan semakin cepat.
                        </p>
                    </div>
                    <a href="{{ route('pelamar.profile.edit') }}" class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading text-xs font-bold transition-colors">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        <span>Lengkapi Profil</span>
                    </a>
                </div>
            @endif

            <!-- Stat Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500">Total Lamaran</p>
                    <p class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-amber-600">Menunggu Review</p>
                    <p class="font-heading text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['waiting'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-blue">Diproses / Interview</p>
                    <p class="font-heading text-2xl sm:text-3xl font-extrabold text-brand-blue mt-1">{{ $stats['processing'] }}</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-emerald-600">Diterima</p>
                    <p class="font-heading text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['accepted'] }}</p>
                </div>
            </div>

            <!-- Applications List -->
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">Riwayat Lamaran Saya</h2>
                        <p class="text-xs text-slate-500">Pantau perkembangan seleksi dan catatan dari tim rekrutmen E-JOBS57.</p>
                    </div>
                </div>

                @if ($applications->count() > 0)
                    <div class="divide-y divide-slate-200">
                        @foreach ($applications as $app)
                            <div class="p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $app->statusPublicBadgeClasses() }}">
                                            {{ $app->status }}
                                        </span>
                                        <span class="text-xs font-mono text-slate-500">{{ $app->application_code }}</span>
                                        <span class="text-xs text-slate-400">&bull;</span>
                                        <span class="text-xs text-slate-500">
                                            Dikirim {{ $app->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <h3 class="font-heading font-bold text-slate-900 text-base sm:text-lg">
                                        {{ $app->jobListing?->title ?? 'Lowongan Kerja' }}
                                    </h3>
                                    <p class="text-sm font-semibold text-brand-blue">
                                        {{ $app->jobListing?->partner?->name ?? '-' }}
                                    </p>
                                    @if ($app->admin_notes)
                                        <div class="mt-2 rounded-lg bg-slate-100 border border-slate-200 px-3 py-2 text-xs text-slate-700">
                                            <strong>Catatan Admin:</strong> {{ $app->admin_notes }}
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($app->jobListing)
                                        <a href="{{ route('lowongan.show', $app->jobListing->slug) }}" class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 font-heading text-xs font-semibold transition-colors">
                                            Info Lowongan
                                        </a>
                                    @endif
                                    <a href="{{ route('pelamar.applications.show', $app) }}" class="px-4 py-2 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading text-xs font-bold transition-colors">
                                        Detail Lamaran
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($applications->hasPages())
                        <div class="px-6 py-4 border-t border-slate-200">
                            {{ $applications->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-10 text-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-brand-blueSoft text-brand-blue flex items-center justify-center mx-auto">
                            <i data-lucide="briefcase" class="w-6 h-6"></i>
                        </div>
                        <h3 class="font-heading font-bold text-slate-900 text-base">Belum Ada Lamaran Terkirim</h3>
                        <p class="text-sm text-slate-600 max-w-md mx-auto">
                            Jelajahi lowongan kerja resmi yang sedang dibuka dan ajukan lamaran Anda secara langsung melalui website.
                        </p>
                        <a href="{{ route('lowongan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading text-sm font-bold transition-colors">
                            <span>Lihat Lowongan Dibuka</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </main>
@endsection

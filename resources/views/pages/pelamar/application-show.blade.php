@extends('layouts.public')

@section('title', 'Detail Lamaran ' . $application->application_code . ' — E-JOBS57')
@section('page_id', 'pelamar-application-detail')

@section('content')
    <main class="flex-1 bg-slate-50 pb-14">
        @include('pages.pelamar._portal-nav')

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('pelamar.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-heading font-semibold text-slate-600 hover:text-brand-blue">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Lamaran Saya</span>
                </a>
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $application->statusPublicBadgeClasses() }}">
                    Status: {{ $application->status }}
                </span>
            </div>

            <!-- Job & Application Header -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-mono text-slate-500">Kode Lamaran: {{ $application->application_code }}</p>
                        <h2 class="font-heading text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">
                            {{ $application->jobListing?->title ?? 'Lowongan Kerja' }}
                        </h2>
                        <p class="font-heading font-semibold text-brand-blue text-sm mt-0.5">
                            {{ $application->jobListing?->partner?->name ?? '-' }}
                        </p>
                    </div>
                    <div class="text-xs text-slate-500 sm:text-right">
                        <p>Dikirim pada</p>
                        <p class="font-semibold text-slate-800">
                            {{ $application->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                    </div>
                </div>

                @if ($application->admin_notes)
                    <div class="rounded-xl bg-brand-blueSoft border border-brand-blue/20 p-4">
                        <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-blue mb-1">
                            Catatan dari Tim E-JOBS57
                        </p>
                        <p class="text-sm text-slate-800 whitespace-pre-line">{{ $application->admin_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Applicant Snapshot -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h3 class="font-heading text-lg font-bold text-slate-900">Data Pelamar yang Dikirim</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-500">Nama Lengkap</p>
                        <p class="font-semibold text-slate-900">{{ $application->applicant_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p class="font-semibold text-slate-900">{{ $application->applicant_email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">No. HP / WhatsApp</p>
                        <p class="font-semibold text-slate-900">{{ $application->applicant_phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Pendidikan Terakhir</p>
                        <p class="font-semibold text-slate-900">{{ $application->applicant_education ?: '-' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-500">Alamat Domisili</p>
                        <p class="font-medium text-slate-800">{{ $application->applicant_address ?: '-' }}</p>
                    </div>
                    @if ($application->cover_note)
                        <div class="sm:col-span-2">
                            <p class="text-xs text-slate-500">Catatan / Promosi Diri</p>
                            <p class="font-medium text-slate-800 whitespace-pre-line">{{ $application->cover_note }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Custom Answers -->
            @if ($application->answers->count() > 0)
                <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <h3 class="font-heading text-lg font-bold text-slate-900">Jawaban Inputan &amp; Berkas Persyaratan</h3>
                    <div class="divide-y divide-slate-200">
                        @foreach ($application->answers as $answer)
                            <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="space-y-0.5">
                                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500">
                                        {{ $answer->field_label }}
                                    </p>
                                    @if ($answer->isFile())
                                        <p class="text-sm font-semibold text-slate-800">{{ $answer->file_name }}</p>
                                    @else
                                        <p class="text-sm text-slate-900 whitespace-pre-line">{{ $answer->answer_text ?: '-' }}</p>
                                    @endif
                                </div>
                                @if ($answer->isFile())
                                    <a href="{{ route('pelamar.applications.file', [$application, $answer]) }}" class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-brand-blueSoft text-brand-blue hover:bg-brand-blue hover:text-white font-heading text-xs font-bold transition-colors">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                        <span>Unduh Berkas</span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </main>
@endsection

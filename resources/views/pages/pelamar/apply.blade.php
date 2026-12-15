@extends('layouts.public')

@section('title', 'Lamar ' . $job->title . ' — E-JOBS57')
@section('page_id', 'pelamar-apply')

@section('content')
    <main class="flex-1 bg-slate-50 py-8 sm:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <a href="{{ route('lowongan.show', $job->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-heading font-semibold text-slate-600 hover:text-brand-blue">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Detail Lowongan</span>
                </a>
            </div>

            <!-- Job Header -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 flex items-start gap-4">
                <div class="w-14 h-14 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center p-2 shrink-0">
                    @if ($job->partner?->logoUrl())
                        <img src="{{ $job->partner->logoUrl() }}" alt="{{ $job->partner->name }}" class="max-h-10 max-w-full object-contain">
                    @else
                        <span class="font-heading font-extrabold text-brand-blue text-sm">{{ $job->partner?->abbr ?? 'PT' }}</span>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-red">Formulir Lamaran Kerja Online</p>
                    <h1 class="font-heading text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">{{ $job->title }}</h1>
                    <p class="text-sm font-semibold text-brand-blue">{{ $job->partner?->name ?? '-' }} &bull; {{ $job->location }}</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-5 py-4 text-sm text-red-700">
                    <p class="font-heading font-bold mb-1">Mohon periksa kembali isian formulir Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Requirements Summary -->
            @if (!empty($job->qualifications) || !empty($job->documents) || $job->application_instructions)
                <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <h2 class="font-heading text-lg font-bold text-slate-900">Syarat &amp; Ketentuan Lowongan</h2>

                    @if ($job->application_instructions)
                        <div class="rounded-lg bg-brand-blueSoft border border-brand-blue/20 p-4 text-sm text-slate-800 whitespace-pre-line">
                            {{ $job->application_instructions }}
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                        @if (!empty($job->qualifications))
                            <div>
                                <p class="font-heading font-bold text-slate-800 mb-2">Kualifikasi yang Harus Dipenuhi:</p>
                                <ul class="space-y-1.5 text-slate-700">
                                    @foreach ($job->qualifications as $qual)
                                        <li class="flex items-start gap-2">
                                            <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-blue shrink-0 mt-0.5"></i>
                                            <span>{{ $qual }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!empty($job->documents))
                            <div>
                                <p class="font-heading font-bold text-slate-800 mb-2">Berkas yang Perlu Disiapkan:</p>
                                <ul class="space-y-1.5 text-slate-700">
                                    @foreach ($job->documents as $doc)
                                        <li class="flex items-start gap-2">
                                            <i data-lucide="file-text" class="w-4 h-4 text-brand-red shrink-0 mt-0.5"></i>
                                            <span>{{ $doc }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Application Form -->
            <form method="POST" action="{{ route('pelamar.apply.store', $job->slug) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- 1. Data Dasar Pelamar -->
                <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
                    <div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">1. Data Diri Pelamar</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Terisi otomatis dari akun pelamar Anda. Pastikan nomor WhatsApp aktif.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Nama Lengkap <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="applicant_name" value="{{ old('applicant_name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Alamat Email
                            </label>
                            <input type="email" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-sm text-slate-600">
                        </div>

                        <div>
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Nomor HP / WhatsApp Aktif <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="applicant_phone" value="{{ old('applicant_phone', $user->phone) }}" required placeholder="081234567890" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div>
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Pendidikan Terakhir <span class="text-brand-red">*</span>
                            </label>
                            <input type="text" name="applicant_education" value="{{ old('applicant_education', $profile->education_level ? $profile->education_level . ($profile->major ? ' - ' . $profile->major : '') : '') }}" required placeholder="Contoh: SMK Teknik Mesin" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Alamat Domisili Saat Ini <span class="text-brand-red">*</span>
                            </label>
                            <textarea name="applicant_address" rows="2" required placeholder="Alamat lengkap tempat tinggal saat ini" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">{{ old('applicant_address', $profile->address) }}</textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Catatan Singkat / Promosi Diri (Opsional)
                            </label>
                            <textarea name="cover_note" rows="2" placeholder="Tuliskan kesiapan kerja atau catatan singkat untuk tim HRD" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">{{ old('cover_note') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Custom Inputan dari Admin -->
                @if ($fields->count() > 0)
                    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
                        <div>
                            <h2 class="font-heading text-lg font-bold text-slate-900">2. Persyaratan &amp; Inputan Khusus Lowongan</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Lengkapi seluruh data atau berkas yang diminta oleh admin untuk posisi ini.</p>
                        </div>

                        <div class="space-y-5">
                            @foreach ($fields as $field)
                                @php
                                    $inputName = "fields[{$field->id}]";
                                    $oldKey = "fields.{$field->id}";
                                    $oldVal = old($oldKey);
                                @endphp

                                <div>
                                    @if ($field->field_type !== 'checkbox')
                                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                            {{ $field->label }}
                                            @if ($field->is_required)
                                                <span class="text-brand-red">*</span>
                                            @else
                                                <span class="text-slate-400 font-normal normal-case">(Opsional)</span>
                                            @endif
                                        </label>
                                    @endif

                                    @if ($field->field_type === 'textarea')
                                        <textarea
                                            name="{{ $inputName }}"
                                            rows="3"
                                            placeholder="{{ $field->placeholder }}"
                                            @if ($field->is_required) required @endif
                                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue"
                                        >{{ $oldVal }}</textarea>
                                    @elseif (in_array($field->field_type, ['number', 'date', 'text'], true))
                                        <input
                                            type="{{ $field->field_type }}"
                                            name="{{ $inputName }}"
                                            value="{{ $oldVal }}"
                                            placeholder="{{ $field->placeholder }}"
                                            @if ($field->is_required) required @endif
                                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue"
                                        >
                                    @elseif ($field->field_type === 'select')
                                        <select
                                            name="{{ $inputName }}"
                                            @if ($field->is_required) required @endif
                                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue"
                                        >
                                            <option value="">-- Pilih Salah Satu --</option>
                                            @foreach ($field->options ?? [] as $opt)
                                                <option value="{{ $opt }}" @selected($oldVal === $opt)>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    @elseif ($field->field_type === 'radio')
                                        <div class="flex flex-wrap gap-3 pt-1">
                                            @foreach ($field->options ?? [] as $opt)
                                                <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-sm text-slate-800 cursor-pointer hover:border-brand-blue">
                                                    <input
                                                        type="radio"
                                                        name="{{ $inputName }}"
                                                        value="{{ $opt }}"
                                                        @checked($oldVal === $opt)
                                                        @if ($field->is_required) required @endif
                                                        class="text-brand-blue focus:ring-brand-blue"
                                                    >
                                                    <span>{{ $opt }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @elseif ($field->field_type === 'checkbox')
                                        <label class="flex items-start gap-3 p-3.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer hover:border-brand-blue">
                                            <input
                                                type="checkbox"
                                                name="{{ $inputName }}"
                                                value="1"
                                                @checked((bool) $oldVal)
                                                @if ($field->is_required) required @endif
                                                class="mt-0.5 rounded border-slate-300 text-brand-blue focus:ring-brand-blue"
                                            >
                                            <span class="text-sm font-semibold text-slate-800">
                                                {{ $field->label }}
                                                @if ($field->is_required)
                                                    <span class="text-brand-red">*</span>
                                                @endif
                                            </span>
                                        </label>
                                    @elseif ($field->field_type === 'file')
                                        <input
                                            type="file"
                                            name="{{ $inputName }}"
                                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                                            @if ($field->is_required) required @endif
                                            class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-blueSoft file:text-brand-blue hover:file:bg-brand-blue hover:file:text-white"
                                        >
                                    @endif

                                    @if ($field->helper_text)
                                        <p class="text-xs text-slate-500 mt-1">{{ $field->helper_text }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Konfirmasi Akhir -->
                <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="confirmed_requirements"
                            value="1"
                            @checked(old('confirmed_requirements'))
                            required
                            class="mt-1 rounded border-slate-300 text-brand-blue focus:ring-brand-blue"
                        >
                        <span class="text-sm text-slate-700 leading-relaxed">
                            Saya menyatakan bahwa seluruh data dan berkas yang saya kirimkan adalah benar, dapat dipertanggungjawabkan, serta memenuhi persyaratan kualifikasi lowongan <strong>{{ $job->title }}</strong>.
                        </span>
                    </label>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-end gap-3 pt-2">
                        <a href="{{ route('lowongan.show', $job->slug) }}" class="px-5 py-3 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 font-heading font-semibold text-sm text-center transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading font-bold text-sm shadow-xs transition-colors cursor-pointer">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Lamaran Sekarang</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </main>
@endsection

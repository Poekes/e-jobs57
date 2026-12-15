@extends('layouts.public')

@section('title', 'Daftar Akun Pelamar — E-JOBS57 Bumiayu')
@section('page_id', 'pelamar-register')

@section('content')
    <main class="flex-1 bg-slate-50 py-12 sm:py-16">
        <div class="max-w-lg mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-6">
                <div class="text-center space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-redSoft text-brand-red font-heading text-xs font-bold">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i> Registrasi Pelamar Baru
                    </span>
                    <h1 class="font-heading text-2xl font-extrabold text-slate-900">Buat Akun Pelamar E-JOBS57</h1>
                    <p class="text-sm text-slate-600">
                        Daftarkan akun Anda satu kali untuk melamar berbagai lowongan kerja resmi di perusahaan mitra kami.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('pelamar.register.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="redirect" value="{{ $redirect }}">

                    <div>
                        <label for="name" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Nama Lengkap (Sesuai KTP) <span class="text-brand-red">*</span>
                        </label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Contoh: Ahmad Pratama"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Alamat Email <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                            >
                        </div>

                        <div>
                            <label for="phone" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                No. HP / WhatsApp <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                placeholder="081234567890"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="education_level" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Pendidikan Terakhir <span class="text-brand-red">*</span>
                        </label>
                        <select
                            id="education_level"
                            name="education_level"
                            required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                        >
                            @foreach (['SMA/SMK', 'D3', 'S1', 'Lainnya'] as $edu)
                                <option value="{{ $edu }}" @selected(old('education_level', 'SMA/SMK') === $edu)>{{ $edu }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Password <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                            >
                        </div>

                        <div>
                            <label for="password_confirmation" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                Konfirmasi Password <span class="text-brand-red">*</span>
                            </label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                            >
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading font-bold text-sm transition-colors cursor-pointer">
                        Daftar Akun Pelamar
                    </button>
                </form>

                <div class="pt-4 border-t border-slate-200 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun pelamar?
                        <a href="{{ route('pelamar.login', $redirect !== '' ? ['redirect' => $redirect] : []) }}" class="font-heading font-bold text-brand-blue hover:underline">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>
@endsection

@extends('layouts.public')

@section('title', 'Masuk Pelamar — E-JOBS57 Bumiayu')
@section('page_id', 'pelamar-login')

@section('content')
    <main class="flex-1 bg-slate-50 py-12 sm:py-16">
        <div class="max-w-md mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-6">
                <div class="text-center space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-blueSoft text-brand-blue font-heading text-xs font-bold">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i> Portal Pelamar E-JOBS57
                    </span>
                    <h1 class="font-heading text-2xl font-extrabold text-slate-900">Masuk ke Akun Pelamar</h1>
                    <p class="text-sm text-slate-600">
                        Masuk untuk melamar lowongan kerja resmi dan memantau status lamaran Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('pelamar.login.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="redirect" value="{{ $redirect }}">

                    <div>
                        <label for="email" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-brand-blue hover:text-brand-red">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-brand-blue"
                        >
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-slate-300 text-brand-blue focus:ring-brand-blue">
                        <span>Ingat sesi login saya</span>
                    </label>

                    <button type="submit" class="w-full py-3 px-4 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading font-bold text-sm transition-colors cursor-pointer">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="pt-4 border-t border-slate-200 text-center space-y-2">
                    <p class="text-sm text-slate-600">
                        Belum memiliki akun pelamar?
                        <a href="{{ route('pelamar.register', $redirect !== '' ? ['redirect' => $redirect] : []) }}" class="font-heading font-bold text-brand-red hover:underline">
                            Daftar Gratis Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </main>
@endsection

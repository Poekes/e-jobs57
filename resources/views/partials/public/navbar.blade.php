@php
    $isHome = request()->routeIs('home');
    $isLowongan = request()->routeIs('lowongan*');
    $isLegalitas = request()->routeIs('legalitas');
    $isGaleri = request()->routeIs('galeri');
    $isPelamar = request()->routeIs('pelamar.*');
    $homeUrl = route('home');
    $authUser = auth()->user();
    $navSettings = $siteSettings ?? [];
    $hasAnyContactNav = collect([
        'contact_address',
        'contact_phone',
        'contact_hours',
        'contact_email',
        'social_instagram',
        'social_facebook',
        'social_tiktok',
        'maps_embed_url',
    ])->contains(fn (string $key): bool => trim((string) ($navSettings[$key] ?? '')) !== '');
@endphp

<!-- ========================================== -->
<!-- 1. STICKY NAVBAR & MOBILE DRAWER           -->
<!-- ========================================== -->
<header id="navbar" class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-slate-200 transition-shadow duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            <!-- Brand Logo -->
            <a href="{{ $homeUrl }}" class="flex items-center gap-3 group focus:outline-none">
                <img src="{{ asset('images/logo.png') }}" alt="Logo E-JOBS57" class="h-11 sm:h-13 w-auto object-contain rounded-lg">
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-6" aria-label="Navigasi Utama">
                <a href="{{ $homeUrl }}" data-nav="beranda" class="nav-link {{ $isHome ? 'active' : '' }} font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Beranda</a>
                <a href="{{ $isHome ? '#tentang' : $homeUrl . '#tentang' }}" data-nav="tentang" class="nav-link font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Tentang Kami</a>
                <a href="{{ $isHome ? '#mitra' : $homeUrl . '#mitra' }}" data-nav="mitra" class="nav-link font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Mitra Perusahaan</a>
                <a href="{{ route('lowongan') }}" data-nav="lowongan" class="nav-link {{ $isLowongan ? 'active' : '' }} font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Lowongan Kerja</a>
                <a href="{{ route('legalitas') }}" data-nav="legalitas" class="nav-link {{ $isLegalitas ? 'active' : '' }} font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Legalitas</a>
                <a href="{{ route('galeri') }}" data-nav="galeri" class="nav-link {{ $isGaleri ? 'active' : '' }} font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Galeri</a>
                @if ($hasAnyContactNav)
                    <a href="{{ $isHome ? '#kontak' : $homeUrl . '#kontak' }}" data-nav="kontak" class="nav-link font-heading text-sm font-semibold text-slate-700 hover:text-brand-blue transition-colors">Kontak</a>
                @endif
            </nav>

            <!-- Desktop Applicant Actions -->
            <div class="hidden lg:flex items-center gap-2.5">
                @if ($authUser && $authUser->isApplicant())
                    <a href="{{ route('pelamar.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg {{ $isPelamar ? 'bg-brand-blue text-white' : 'bg-brand-blueSoft text-brand-blue hover:bg-brand-blue hover:text-white' }} font-heading text-xs font-bold transition-colors">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>Portal Pelamar</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 font-heading text-xs font-semibold transition-colors cursor-pointer">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                @elseif ($authUser && $authUser->isAdmin())
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-brand-blue text-white hover:bg-brand-blueDark font-heading text-xs font-bold transition-colors">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Dashboard Admin</span>
                    </a>
                @else
                    <a href="{{ route('pelamar.login') }}" class="px-3.5 py-2 rounded-lg border border-slate-300 text-slate-700 hover:border-brand-blue hover:text-brand-blue font-heading text-xs font-semibold transition-colors">
                        Masuk Pelamar
                    </a>
                    <a href="{{ route('pelamar.register') }}" class="px-3.5 py-2 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading text-xs font-bold transition-colors">
                        Daftar Pelamar
                    </a>
                @endif
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center lg:hidden">
                <button id="mobile-menu-btn" type="button" class="p-2.5 rounded-lg text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-brand-blue" aria-label="Buka Menu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Drawer Overlay -->
<div id="mobile-drawer-overlay" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden transition-opacity opacity-0"></div>

<!-- Mobile Drawer Panel -->
<aside id="mobile-drawer" class="fixed top-0 right-0 z-50 h-full w-72 max-w-[85vw] bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
    <div class="flex items-center justify-between p-5 border-b border-slate-200">
        <span class="font-heading font-extrabold text-lg">
            <span class="text-brand-blue">E-JOBS</span><span class="text-brand-red">57</span>
        </span>
        <button id="close-drawer-btn" type="button" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Tutup Menu">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto p-4 space-y-1">
        <a href="{{ $homeUrl }}" data-mobile-nav="beranda" class="mobile-nav-link {{ $isHome ? 'bg-slate-100 text-brand-blue' : 'text-slate-700' }} flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="home" class="w-4 h-4 text-slate-400"></i> Beranda
        </a>
        <a href="{{ $isHome ? '#tentang' : $homeUrl . '#tentang' }}" data-mobile-nav="tentang" class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="building-2" class="w-4 h-4 text-slate-400"></i> Tentang Kami
        </a>
        <a href="{{ $isHome ? '#mitra' : $homeUrl . '#mitra' }}" data-mobile-nav="mitra" class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="handshake" class="w-4 h-4 text-slate-400"></i> Mitra Perusahaan
        </a>
        <a href="{{ route('lowongan') }}" data-mobile-nav="lowongan" class="mobile-nav-link {{ $isLowongan ? 'bg-slate-100 text-brand-blue' : 'text-slate-700' }} flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="briefcase" class="w-4 h-4 text-slate-400"></i> Lowongan Kerja
        </a>
        <a href="{{ route('legalitas') }}" data-mobile-nav="legalitas" class="mobile-nav-link {{ $isLegalitas ? 'bg-slate-100 text-brand-blue' : 'text-slate-700' }} flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i> Legalitas
        </a>
        <a href="{{ route('galeri') }}" data-mobile-nav="galeri" class="mobile-nav-link {{ $isGaleri ? 'bg-slate-100 text-brand-blue' : 'text-slate-700' }} flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
            <i data-lucide="image" class="w-4 h-4 text-slate-400"></i> Galeri
        </a>
        @if ($hasAnyContactNav)
            <a href="{{ $isHome ? '#kontak' : $homeUrl . '#kontak' }}" data-mobile-nav="kontak" class="mobile-nav-link flex items-center gap-3 px-4 py-3 rounded-lg text-slate-700 hover:bg-slate-50 hover:text-brand-blue font-heading font-semibold text-sm">
                <i data-lucide="phone" class="w-4 h-4 text-slate-400"></i> Kontak
            </a>
        @endif

        <div class="pt-4 mt-4 border-t border-slate-200 space-y-2">
            @if ($authUser && $authUser->isApplicant())
                <a href="{{ route('pelamar.dashboard') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-brand-blue text-white font-heading font-bold text-sm">
                    <i data-lucide="user-check" class="w-4 h-4"></i> Portal Pelamar
                </a>
                <a href="{{ route('pelamar.profile.edit') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-heading font-semibold text-sm">
                    <i data-lucide="user" class="w-4 h-4"></i> Profil &amp; Biodata
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-slate-100 text-slate-700 font-heading font-semibold text-sm">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                    </button>
                </form>
            @elseif ($authUser && $authUser->isAdmin())
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-brand-blue text-white font-heading font-bold text-sm">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard Admin
                </a>
            @else
                <a href="{{ route('pelamar.login') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-heading font-semibold text-sm">
                    <i data-lucide="log-in" class="w-4 h-4"></i> Masuk Pelamar
                </a>
                <a href="{{ route('pelamar.register') }}" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-brand-red text-white font-heading font-bold text-sm">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Daftar Akun Pelamar
                </a>
            @endif
        </div>
    </nav>
</aside>

@php
    $isHome = request()->routeIs('home');
    $homeUrl = route('home');
    $footerContact = $siteSettings ?? [];
    $hasAnyContactFooter = collect([
        'contact_address',
        'contact_phone',
        'contact_hours',
        'contact_email',
        'social_instagram',
        'social_facebook',
        'social_tiktok',
        'maps_embed_url',
    ])->contains(fn (string $key): bool => trim((string) ($footerContact[$key] ?? '')) !== '');
@endphp

<!-- ========================================== -->
<!-- FOOTER                                     -->
<!-- ========================================== -->
<footer class="bg-brand-blueDark text-slate-200 pt-14 pb-8 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-white/15">
            <!-- Brand -->
            <div class="md:col-span-5 space-y-4">
                <div class="inline-flex items-center rounded-xl bg-white p-2 shadow-xs">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo E-JOBS57" class="h-12 w-auto object-contain">
                </div>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-sm">
                    Lembaga penyaluran tenaga kerja dan pusat informasi lowongan pekerjaan terpercaya di Bumiayu, Kabupaten Brebes sejak tahun 2015.
                </p>
            </div>

            <!-- Navigation -->
            <div class="md:col-span-3">
                <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-4">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ $homeUrl }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ $isHome ? '#tentang' : $homeUrl . '#tentang' }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ $isHome ? '#mitra' : $homeUrl . '#mitra' }}" class="hover:text-white transition-colors">Mitra Perusahaan</a></li>
                    <li><a href="{{ route('lowongan') }}" class="hover:text-white transition-colors font-semibold text-white">Halaman Lowongan Kerja</a></li>
                    <li><a href="{{ route('legalitas') }}" class="hover:text-white transition-colors">Legalitas</a></li>
                    <li><a href="{{ route('galeri') }}" class="hover:text-white transition-colors">Galeri</a></li>
                    @if ($hasAnyContactFooter)
                        <li><a href="{{ $isHome ? '#kontak' : $homeUrl . '#kontak' }}" class="hover:text-white transition-colors">Kontak</a></li>
                    @endif
                </ul>
            </div>

            @php
                $fAddress = trim((string) ($footerContact['contact_address'] ?? ''));
                $fPhone = trim((string) ($footerContact['contact_phone'] ?? ''));
                $fEmail = trim((string) ($footerContact['contact_email'] ?? ''));
            @endphp

            @if ($fAddress !== '' || $fPhone !== '' || $fEmail !== '')
                <!-- Contact Summary -->
                <div class="md:col-span-4">
                    <h4 class="font-heading font-bold text-white text-sm uppercase tracking-wider mb-4">Kontak Resmi</h4>
                    <ul class="space-y-3 text-sm text-slate-300">
                        @if ($fAddress !== '')
                            <li class="flex items-start gap-2.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-brand-red shrink-0 mt-1"></i>
                                <span>{{ $fAddress }}</span>
                            </li>
                        @endif
                        @if ($fPhone !== '')
                            <li class="flex items-center gap-2.5">
                                <i data-lucide="phone" class="w-4 h-4 text-brand-red shrink-0"></i>
                                <span>{{ $fPhone }}</span>
                            </li>
                        @endif
                        @if ($fEmail !== '')
                            <li class="flex items-center gap-2.5">
                                <i data-lucide="mail" class="w-4 h-4 text-brand-red shrink-0"></i>
                                <span>{{ $fEmail }}</span>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm text-slate-400">
            <p>&copy; <span id="current-year">{{ date('Y') }}</span> E-JOBS57 Bumiayu. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-4">
                <span>Menghubungkan Talenta dengan Peluang Kerja.</span>
                <span class="text-white/20">|</span>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white font-heading text-xs font-semibold transition-colors">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        <span>Dashboard Admin</span>
                    </a>
                @elseif (auth()->user()?->isApplicant())
                    <a href="{{ route('pelamar.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white font-heading text-xs font-semibold transition-colors">
                        <i data-lucide="user-check" class="w-3.5 h-3.5"></i>
                        <span>Portal Pelamar</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white font-heading text-xs font-semibold transition-colors">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                        <span>Admin Login</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</footer>

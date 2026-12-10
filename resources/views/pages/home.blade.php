@extends('layouts.public')

@section('title', 'E-JOBS57 — Company Profile & Pusat Informasi Lowongan Kerja Bumiayu')
@section('page_id', 'beranda')

@section('content')
    <main id="page-beranda" class="page-view flex-1">
        <!-- HERO SECTION -->
        <section id="beranda-top" class="bg-white pt-12 pb-16 sm:pt-20 sm:pb-24 border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <div class="lg:col-span-7">
                        <p class="font-heading text-sm font-bold text-brand-blue uppercase tracking-wider mb-3">
                            E-JOBS57 Bumiayu &bull; Lembaga Penyaluran Tenaga Kerja
                        </p>
                        <h1 class="font-heading text-3xl sm:text-5xl font-extrabold text-slate-900 leading-[1.18] mb-5">
                            Menghubungkan Talenta dengan <span class="text-brand-blue">Peluang</span> <span class="text-brand-red">Kerja.</span>
                        </h1>
                        <div class="w-12 h-1 bg-brand-red mb-6"></div>
                        <p class="text-slate-600 text-base sm:text-lg leading-relaxed mb-8 max-w-2xl">
                            E-JOBS57 hadir sejak tahun 2015 sebagai pusat informasi lowongan kerja dan layanan penyaluran tenaga kerja yang resmi, transparan, dan terpercaya bagi masyarakat Bumiayu dan sekitarnya.
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5">
                            <a href="{{ route('lowongan') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-brand-red hover:bg-brand-redDark text-white font-heading font-semibold text-sm sm:text-base transition-colors">
                                <i data-lucide="briefcase" class="w-4 h-4"></i>
                                <span>Buka Halaman Lowongan Kerja</span>
                            </a>
                            <a href="#tentang" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-white hover:bg-slate-50 text-brand-blue border border-brand-blue font-heading font-semibold text-sm sm:text-base transition-colors">
                                <span>Profil Perusahaan</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 flex items-center justify-center">
                        <div class="relative p-6 sm:p-8 rounded-full bg-slate-50 border border-slate-200/80 shadow-sm">
                            <img
                                src="{{ asset('images/logo-circle.png') }}"
                                alt="Logo Resmi E-JOBS57"
                                class="w-52 h-52 sm:w-64 sm:h-64 md:w-72 md:h-72 object-contain"
                            >
                        </div>
                    </div>
                </div>

                <!-- 3 Credibility Numbers Grid -->
                <div class="mt-14 sm:mt-16 pt-10 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8">
                    <div class="border-l-4 border-brand-blue pl-4">
                        <p class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">Berdiri Sejak 2015</p>
                        <p class="text-sm text-slate-600 mt-1">Pengalaman melayani pencari kerja Bumiayu</p>
                    </div>
                    <div class="border-l-4 border-brand-red pl-4">
                        <p class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $partnerCount ?? 15 }} Mitra Industri Nasional</p>
                        <p class="text-sm text-slate-600 mt-1">Kerja sama rekrutmen perusahaan resmi</p>
                    </div>
                    <div class="border-l-4 border-brand-blue pl-4">
                        <p class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900">Penyaluran Resmi Bumiayu</p>
                        <p class="text-sm text-slate-600 mt-1">Terdaftar izin penyaluran tenaga kerja</p>
                    </div>
                </div>

                <!-- Preview Lowongan Kerja di Beranda (3 Lowongan Terbaru) -->
                <div class="mt-12 sm:mt-14">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <h2 class="font-heading text-xl sm:text-2xl font-bold text-slate-900">Informasi Lowongan Terkini</h2>
                        <a href="{{ route('lowongan') }}" class="inline-flex items-center gap-1.5 font-heading text-sm font-bold text-brand-blue hover:text-brand-red transition-colors">
                            <span>Lihat Semua Lowongan</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    <div id="home-jobs-preview" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Injected by JS -->
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION TENTANG KAMI -->
        <section id="tentang" class="scroll-mt-20 py-16 sm:py-24 bg-slate-50 border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-12">
                    <h2 class="font-heading text-2xl sm:text-4xl font-bold text-slate-900">Tentang Kami</h2>
                    <div class="section-accent-line"></div>
                    <p class="text-slate-600 mt-4">Perjalanan E-JOBS57 dalam membangun jembatan karier yang terpercaya bagi masyarakat Bumiayu dan sekitarnya.</p>
                </div>

                <!-- Sejarah Perusahaan -->
                <div class="bg-white rounded-lg p-6 sm:p-8 border border-slate-200 space-y-4 text-slate-700">
                    <h3 class="font-heading text-xl font-bold text-brand-blue">Sejarah Perusahaan</h3>
                    <p>
                        <strong class="text-slate-900">E-JOBS57 Bumiayu</strong> didirikan pada tahun <strong>2015</strong> oleh <strong>Novi Wahyu Damayanti</strong> sebagai bentuk kepedulian terhadap kebutuhan informasi lowongan pekerjaan di wilayah Bumiayu dan sekitarnya.
                    </p>
                    <p>
                        Berawal dari kebutuhan masyarakat akan akses informasi pekerjaan yang terpercaya, E-JOBS57 hadir untuk menghubungkan pencari kerja dengan perusahaan melalui layanan informasi lowongan kerja dan fasilitasi rekrutmen tenaga kerja.
                    </p>
                    <p>
                        Seiring perkembangan teknologi, E-JOBS57 terus berinovasi dengan mengembangkan layanan berbasis digital, memperluas jaringan kemitraan, serta memberikan edukasi kesiapan kerja bagi masyarakat.
                    </p>

                    <!-- Key Info Grid -->
                    <div class="pt-5 mt-5 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Pendiri</span>
                            <span class="font-heading font-bold text-slate-900 text-base">Novi Wahyu Damayanti</span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Tahun Berdiri</span>
                            <span class="font-heading font-bold text-slate-900 text-base">2015</span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block">Lokasi</span>
                            <span class="font-heading font-bold text-slate-900 text-base">Bumiayu, Kab. Brebes</span>
                        </div>
                    </div>
                </div>

                <!-- Layanan Utama E-JOBS57 -->
                <div class="mt-14">
                    <h3 class="font-heading text-xl sm:text-2xl font-bold text-slate-900 mb-6">Layanan Utama E-JOBS57</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="bg-white rounded-lg p-6 border border-slate-200">
                            <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center mb-4">
                                <i data-lucide="file-search" class="w-5 h-5"></i>
                            </div>
                            <h4 class="font-heading font-bold text-slate-900 text-base mb-2">Informasi Lowongan Kerja</h4>
                            <p class="text-sm text-slate-600">Publikasi lowongan pekerjaan terbaru yang resmi dan terverifikasi dari berbagai perusahaan mitra.</p>
                        </div>
                        <div class="bg-white rounded-lg p-6 border border-slate-200">
                            <div class="w-10 h-10 rounded-lg bg-brand-redSoft text-brand-red flex items-center justify-center mb-4">
                                <i data-lucide="users" class="w-5 h-5"></i>
                            </div>
                            <h4 class="font-heading font-bold text-slate-900 text-base mb-2">Fasilitasi Rekrutmen</h4>
                            <p class="text-sm text-slate-600">Pendampingan proses seleksi administrasi hingga penempatan tenaga kerja secara transparan.</p>
                        </div>
                        <div class="bg-white rounded-lg p-6 border border-slate-200">
                            <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center mb-4">
                                <i data-lucide="handshake" class="w-5 h-5"></i>
                            </div>
                            <h4 class="font-heading font-bold text-slate-900 text-base mb-2">Kemitraan Perusahaan</h4>
                            <p class="text-sm text-slate-600">Kerja sama penyediaan sumber daya manusia yang kompeten bagi HRD perusahaan nasional.</p>
                        </div>
                        <div class="bg-white rounded-lg p-6 border border-slate-200">
                            <div class="w-10 h-10 rounded-lg bg-brand-redSoft text-brand-red flex items-center justify-center mb-4">
                                <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            </div>
                            <h4 class="font-heading font-bold text-slate-900 text-base mb-2">Edukasi Kesiapan Kerja</h4>
                            <p class="text-sm text-slate-600">Pembekalan wawasan dunia industri, kesiapan mental, dan kelengkapan dokumen bagi pencari kerja.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION MITRA PERUSAHAAN -->
        <section id="mitra" class="scroll-mt-20 py-16 sm:py-24 bg-white border-b border-slate-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mb-10">
                    <h2 class="font-heading text-2xl sm:text-4xl font-bold text-slate-900">Mitra Perusahaan</h2>
                    <div class="section-accent-line"></div>
                    <p class="text-slate-600 mt-4">Daftar {{ $partnerCount ?? 15 }} perusahaan nasional yang telah menjalin kerja sama rekrutmen tenaga kerja bersama E-JOBS57.</p>
                </div>

                <!-- 15 Partners Grid -->
                <div id="partners-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <!-- Injected by JS -->
                </div>
            </div>
        </section>

        @php
            $contactAddress = trim((string) ($siteSettings['contact_address'] ?? ''));
            $contactPhone = trim((string) ($siteSettings['contact_phone'] ?? ''));
            $contactHours = trim((string) ($siteSettings['contact_hours'] ?? ''));
            $contactEmail = trim((string) ($siteSettings['contact_email'] ?? ''));
            $socialIg = trim((string) ($siteSettings['social_instagram'] ?? ''));
            $socialFb = trim((string) ($siteSettings['social_facebook'] ?? ''));
            $socialTt = trim((string) ($siteSettings['social_tiktok'] ?? ''));
            $mapsUrl = trim((string) ($siteSettings['maps_embed_url'] ?? ''));

            $hasSocials = $socialIg !== '' || $socialFb !== '' || $socialTt !== '';
            $hasContactInfo = $contactAddress !== '' || $contactPhone !== '' || $contactHours !== '' || $contactEmail !== '' || $hasSocials;
            $hasAnyContact = $hasContactInfo || $mapsUrl !== '';
        @endphp

        @if ($hasAnyContact)
            <!-- SECTION KONTAK -->
            <section id="kontak" class="scroll-mt-20 py-16 sm:py-24 bg-slate-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl mb-12">
                        <h2 class="font-heading text-2xl sm:text-4xl font-bold text-slate-900">Kontak</h2>
                        <div class="section-accent-line"></div>
                        <p class="text-slate-600 mt-4">Hubungi tim admin E-JOBS57 untuk informasi pendaftaran kerja maupun kerja sama rekrutmen perusahaan.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                        @if ($hasContactInfo)
                            <!-- Contact Info Card -->
                            <div class="{{ $mapsUrl !== '' ? 'lg:col-span-5' : 'lg:col-span-12' }} bg-white rounded-lg p-6 sm:p-8 border border-slate-200 flex flex-col justify-between space-y-6">
                                <div class="space-y-5">
                                    @if ($contactAddress !== '')
                                        <div class="flex items-start gap-4">
                                            <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0 mt-0.5">
                                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-heading font-bold text-slate-900 text-base">Alamat Kantor</h3>
                                                <p class="text-sm sm:text-base text-slate-600 mt-1">{{ $contactAddress }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($contactPhone !== '')
                                        <div class="flex items-start gap-4">
                                            <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0 mt-0.5">
                                                <i data-lucide="phone" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-heading font-bold text-slate-900 text-base">Telepon Kantor</h3>
                                                <p class="text-sm sm:text-base text-slate-700 font-semibold mt-1">{{ $contactPhone }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($contactHours !== '')
                                        <div class="flex items-start gap-4">
                                            <div class="w-10 h-10 rounded-lg bg-brand-blueSoft text-brand-blue flex items-center justify-center shrink-0 mt-0.5">
                                                <i data-lucide="clock" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-heading font-bold text-slate-900 text-base">Jam Operasional</h3>
                                                <p class="text-sm sm:text-base text-slate-600 mt-1">{{ $contactHours }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($contactEmail !== '')
                                        <div class="flex items-start gap-4">
                                            <div class="w-10 h-10 rounded-lg bg-brand-redSoft text-brand-red flex items-center justify-center shrink-0 mt-0.5">
                                                <i data-lucide="mail" class="w-5 h-5"></i>
                                            </div>
                                            <div>
                                                <h3 class="font-heading font-bold text-slate-900 text-base">Email</h3>
                                                <a href="mailto:{{ $contactEmail }}" class="text-sm sm:text-base text-brand-blue hover:underline mt-1 block">{{ $contactEmail }}</a>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($hasSocials)
                                        <div class="pt-4 border-t border-slate-200">
                                            <h3 class="font-heading font-bold text-slate-900 text-sm mb-3">Media Sosial Resmi</h3>
                                            <div class="flex flex-wrap items-center gap-2.5">
                                                @if ($socialIg !== '')
                                                    <a href="{{ $socialIg }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-700 hover:border-brand-red hover:text-brand-red font-heading text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                                        <i data-lucide="instagram" class="w-4 h-4"></i> Instagram
                                                    </a>
                                                @endif
                                                @if ($socialFb !== '')
                                                    <a href="{{ $socialFb }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-700 hover:border-brand-blue hover:text-brand-blue font-heading text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                                        <i data-lucide="facebook" class="w-4 h-4"></i> Facebook
                                                    </a>
                                                @endif
                                                @if ($socialTt !== '')
                                                    <a href="{{ $socialTt }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-300 text-slate-700 hover:border-slate-900 hover:text-slate-900 font-heading text-xs font-semibold flex items-center gap-1.5 transition-colors">
                                                        <i data-lucide="video" class="w-4 h-4"></i> TikTok
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($mapsUrl !== '')
                            <!-- Google Maps Embed -->
                            <div class="{{ $hasContactInfo ? 'lg:col-span-7' : 'lg:col-span-12' }} bg-white rounded-lg overflow-hidden border border-slate-200 min-h-[340px] sm:min-h-[420px]">
                                <iframe
                                    title="Lokasi Kantor E-JOBS57 Bumiayu, Kabupaten Brebes"
                                    src="{{ $mapsUrl }}"
                                    class="w-full h-full min-h-[340px] sm:min-h-[420px] border-0"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    </main>
@endsection

@push('scripts')
    <script>
        window.__EJOBS_DATA__ = @json(['partners' => $partners, 'jobs' => $jobs]);
    </script>
@endpush

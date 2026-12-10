<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-JOBS57 — Company Profile & Pusat Informasi Lowongan Kerja Bumiayu')</title>
    <meta name="description" content="@yield('meta_description', 'E-JOBS57 Bumiayu adalah lembaga penyaluran tenaga kerja dan pusat informasi lowongan kerja terpercaya sejak 2015 yang menghubungkan talenta dengan perusahaan mitra nasional.')">

    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Source Sans 3 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="public-site bg-white text-slate-800 selection:bg-brand-blue selection:text-white flex flex-col min-h-screen" data-page="@yield('page_id', 'beranda')">

    @include('partials.public.navbar')

    @yield('content')

    @include('partials.public.footer')

    @include('partials.public.modals')

    @stack('scripts')
</body>
</html>

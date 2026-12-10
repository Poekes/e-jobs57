<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 dark:bg-zinc-950 text-slate-800 dark:text-zinc-100 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center p-4 sm:p-6 md:p-10">
            <div class="w-full max-w-md">
                <!-- Brand Header -->
                <div class="flex justify-center mb-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-xl bg-white border border-slate-200 px-4 py-2.5 shadow-xs focus:outline-none">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo E-JOBS57" class="h-12 w-auto object-contain">
                    </a>
                </div>

                <!-- Card Container -->
                <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
                    <div class="h-1.5 w-full bg-gradient-to-r from-brand-blue via-brand-blue to-brand-red"></div>
                    <div class="p-6 sm:p-8 flex flex-col gap-6">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Back to Website Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-brand-blue dark:text-zinc-400 dark:hover:text-white transition-colors">
                        <span>&larr; Kembali ke Beranda Website</span>
                    </a>
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

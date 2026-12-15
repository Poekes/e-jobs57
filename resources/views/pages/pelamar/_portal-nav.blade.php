<div class="bg-white border-b border-slate-200 pt-8 pb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-heading font-bold uppercase tracking-wider text-brand-red">Portal Pelamar E-JOBS57</p>
                <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    Halo, {{ auth()->user()->name }}
                </h1>
                <p class="text-sm text-slate-600 mt-0.5">{{ auth()->user()->email }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pelamar.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg font-heading text-xs sm:text-sm font-semibold transition-colors {{ request()->routeIs('pelamar.dashboard', 'pelamar.applications.*') ? 'bg-brand-blue text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    <i data-lucide="briefcase" class="w-4 h-4"></i>
                    <span>Lamaran Saya</span>
                </a>
                <a href="{{ route('pelamar.profile.edit') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg font-heading text-xs sm:text-sm font-semibold transition-colors {{ request()->routeIs('pelamar.profile.*') ? 'bg-brand-blue text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    <i data-lucide="user-cog" class="w-4 h-4"></i>
                    <span>Profil &amp; Biodata</span>
                </a>
                <a href="{{ route('lowongan') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-brand-red text-brand-red hover:bg-brand-red hover:text-white font-heading text-xs sm:text-sm font-semibold transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Cari Lowongan</span>
                </a>
            </div>
        </div>
    </div>
</div>

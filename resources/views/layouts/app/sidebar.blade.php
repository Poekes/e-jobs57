<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 dark:bg-zinc-800 text-slate-800 dark:text-zinc-100 antialiased">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group heading="Menu Utama" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')">
                        Dashboard
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="briefcase" :href="route('admin.jobs.index')" :current="request()->routeIs('admin.jobs.*')">
                        Lowongan Kerja
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="building-office-2" :href="route('admin.partners.index')" :current="request()->routeIs('admin.partners.*')">
                        Mitra Perusahaan
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="photo" :href="route('admin.galleries.index')" :current="request()->routeIs('admin.galleries.*')">
                        Galeri Kegiatan
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="document-text" :href="route('admin.settings.edit')" :current="request()->routeIs('admin.settings.*')">
                        Legalitas &amp; Kontak
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @php
                    $pendingApplicationsCount = \App\Models\JobApplication::query()
                        ->where('status', \App\Models\JobApplication::STATUS_WAITING)
                        ->count();
                @endphp
                <flux:sidebar.group heading="Pelamar &amp; Seleksi" class="grid">
                    <flux:sidebar.item
                        icon="inbox"
                        :href="route('admin.applications.index')"
                        :current="request()->routeIs('admin.applications.*')"
                        :badge="$pendingApplicationsCount > 0 ? $pendingApplicationsCount : null"
                    >
                        Lamaran Masuk
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="users"
                        :href="route('admin.applicants.index')"
                        :current="request()->routeIs('admin.applicants.*')"
                    >
                        Akun Pelamar
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="adjustments-horizontal"
                        :href="route('admin.application-template.edit')"
                        :current="request()->routeIs('admin.application-template.*')"
                    >
                        Template Input Pelamar
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="cog-6-tooth" :href="route('profile.edit')" :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')">
                    Pengaturan Akun
                </flux:sidebar.item>
                <flux:sidebar.item icon="arrow-top-right-on-square" :href="route('home')" target="_blank">
                    Lihat Website
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden border-b border-slate-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            Pengaturan Akun
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            Keluar
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

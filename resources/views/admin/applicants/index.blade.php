<x-layouts::app title="Akun Pelamar Terdaftar — E-JOBS57">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Akun Pelamar Terdaftar</flux:heading>
                <flux:text class="mt-1">Daftar pencari kerja yang telah mendaftar akun di website E-JOBS57.</flux:text>
            </div>
            <flux:button variant="outline" icon="inbox" :href="route('admin.applications.index')">
                Lihat Semua Lamaran
            </flux:button>
        </div>

        <form method="GET" action="{{ route('admin.applicants.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <flux:input name="q" value="{{ $search }}" placeholder="Cari nama, email, atau nomor HP pelamar..." icon="magnifying-glass" />
            </div>
            <div class="flex gap-2">
                <flux:button type="submit" variant="filled">Cari</flux:button>
                @if ($search !== '')
                    <flux:button variant="ghost" :href="route('admin.applicants.index')">Reset</flux:button>
                @endif
            </div>
        </form>

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60 text-left text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        <tr>
                            <th class="px-6 py-3">Nama &amp; Kontak</th>
                            <th class="px-6 py-3">Pendidikan</th>
                            <th class="px-6 py-3">Kelengkapan Profil</th>
                            <th class="px-6 py-3">Total Lamaran</th>
                            <th class="px-6 py-3">Terdaftar</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($applicants as $applicant)
                            @php
                                $profile = $applicant->applicantProfile;
                            @endphp
                            <tr class="hover:bg-zinc-50/70 dark:hover:bg-zinc-800/40">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $applicant->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $applicant->email }}</div>
                                    <div class="text-xs text-zinc-500">{{ $applicant->phone ?: '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-700 dark:text-zinc-300">
                                    <div>{{ $profile?->education_level ?: '-' }}</div>
                                    <div class="text-xs text-zinc-500">{{ $profile?->major ?: '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-zinc-700 dark:text-zinc-300">
                                    {{ $profile ? $profile->completenessPercentage() : 0 }}%
                                </td>
                                <td class="px-6 py-4">
                                    <flux:badge color="blue" size="sm">{{ $applicant->job_applications_count ?? 0 }} lamaran</flux:badge>
                                </td>
                                <td class="px-6 py-4 text-xs text-zinc-500">
                                    {{ $applicant->created_at?->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <flux:button size="xs" variant="filled" :href="route('admin.applicants.show', $applicant)">
                                        Lihat Profil
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-zinc-500">
                                    Belum ada pelamar yang mendaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($applicants->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $applicants->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>

<x-layouts::app :title="'Profil Pelamar: ' . $applicant->name . ' — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-5xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">{{ $applicant->name }}</flux:heading>
                <flux:text class="mt-1">{{ $applicant->email }} &bull; {{ $applicant->phone ?: 'No. HP belum diisi' }}</flux:text>
            </div>
            <flux:button variant="ghost" icon="arrow-left" :href="route('admin.applicants.index')">
                Kembali
            </flux:button>
        </div>

        @php
            $profile = $applicant->applicantProfile;
        @endphp

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
            <div class="flex items-center justify-between gap-4">
                <flux:heading size="lg">Biodata Pelamar</flux:heading>
                @if ($profile?->default_cv_path)
                    <flux:button size="xs" variant="primary" icon="arrow-down-tray" :href="route('admin.applicants.cv', $applicant)">
                        Unduh CV Default
                    </flux:button>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-xs text-zinc-500">NIK</p>
                    <p class="font-semibold text-zinc-900 dark:text-white">{{ $profile?->nik ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-zinc-500">Tempat, Tanggal Lahir</p>
                    <p class="font-semibold text-zinc-900 dark:text-white">
                        {{ $profile?->birth_place ?: '-' }}{{ $profile?->birth_date ? ', ' . $profile->birth_date->format('d/m/Y') : '' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-zinc-500">Jenis Kelamin</p>
                    <p class="font-semibold text-zinc-900 dark:text-white">{{ $profile?->gender ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-zinc-500">Pendidikan Terakhir</p>
                    <p class="font-semibold text-zinc-900 dark:text-white">{{ $profile?->education_level ?: '-' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs text-zinc-500">Sekolah / Universitas &amp; Jurusan</p>
                    <p class="font-semibold text-zinc-900 dark:text-white">{{ $profile?->major ?: '-' }}</p>
                </div>
                <div class="sm:col-span-3">
                    <p class="text-xs text-zinc-500">Alamat Domisili</p>
                    <p class="text-zinc-800 dark:text-zinc-200">{{ $profile?->address ?: '-' }}</p>
                </div>
                <div class="sm:col-span-3">
                    <p class="text-xs text-zinc-500">Pengalaman Kerja / Keahlian</p>
                    <p class="text-zinc-800 dark:text-zinc-200 whitespace-pre-line">{{ $profile?->experience_summary ?: '-' }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-200 dark:border-zinc-700">
                <flux:heading size="lg">Riwayat Lamaran Pelamar ({{ $applicant->jobApplications->count() }})</flux:heading>
            </div>
            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($applicant->jobApplications as $app)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs text-zinc-500">{{ $app->application_code }}</span>
                                <flux:badge :color="$app->statusBadgeColor()" size="sm">{{ $app->status }}</flux:badge>
                            </div>
                            <p class="font-semibold text-zinc-900 dark:text-white mt-1">{{ $app->jobListing?->title ?? '-' }}</p>
                            <p class="text-xs text-zinc-500">{{ $app->jobListing?->partner?->name ?? '-' }} &bull; {{ $app->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                        <flux:button size="xs" variant="filled" :href="route('admin.applications.show', $app)">
                            Lihat Lamaran
                        </flux:button>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-zinc-500">
                        Pelamar ini belum mengirimkan lamaran kerja.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts::app>

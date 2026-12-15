<x-layouts::app :title="'Detail Lamaran ' . $application->application_code . ' — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-6xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <flux:heading size="xl">{{ $application->applicant_name }}</flux:heading>
                    <flux:badge :color="$application->statusBadgeColor()" size="sm">{{ $application->status }}</flux:badge>
                </div>
                <flux:text class="mt-1">
                    Kode Lamaran: <span class="font-mono font-semibold">{{ $application->application_code }}</span> &bull;
                    Dikirim {{ $application->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                </flux:text>
            </div>
            <div class="flex items-center gap-2">
                @if ($application->user)
                    <flux:button variant="outline" icon="user" :href="route('admin.applicants.show', $application->user)">
                        Lihat Profil Akun
                    </flux:button>
                @endif
                <flux:button variant="ghost" icon="arrow-left" :href="route('admin.applications.index')">
                    Kembali
                </flux:button>
            </div>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Applicant Details & Custom Answers -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Data Pelamar -->
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
                    <flux:heading size="lg">Data Pelamar</flux:heading>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-xs text-zinc-500">Nama Lengkap</p>
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $application->applicant_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-500">Alamat Email</p>
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $application->applicant_email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-500">Nomor HP / WhatsApp</p>
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $application->applicant_phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-zinc-500">Pendidikan Terakhir</p>
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $application->applicant_education ?: '-' }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-xs text-zinc-500">Alamat Domisili</p>
                            <p class="text-zinc-800 dark:text-zinc-200">{{ $application->applicant_address ?: '-' }}</p>
                        </div>
                        @if ($application->cover_note)
                            <div class="sm:col-span-2">
                                <p class="text-xs text-zinc-500">Catatan / Promosi Diri Pelamar</p>
                                <p class="text-zinc-800 dark:text-zinc-200 whitespace-pre-line">{{ $application->cover_note }}</p>
                            </div>
                        @endif
                    </div>

                    @php
                        $profile = $application->user?->applicantProfile;
                    @endphp
                    @if ($profile)
                        <div class="pt-4 border-t border-zinc-200 dark:border-zinc-700 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-zinc-500">NIK</p>
                                <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $profile->nik ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-zinc-500">Tempat, Tgl Lahir</p>
                                <p class="font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $profile->birth_place ?: '-' }}{{ $profile->birth_date ? ', ' . $profile->birth_date->format('d/m/Y') : '' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-zinc-500">Jenis Kelamin</p>
                                <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $profile->gender ?: '-' }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Custom Input Answers & Files -->
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
                    <flux:heading size="lg">Jawaban Persyaratan &amp; Inputan Custom</flux:heading>

                    @if ($application->answers->count() > 0)
                        <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                            @foreach ($application->answers as $answer)
                                <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1">
                                        <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">
                                            {{ $answer->field_label }}
                                        </p>
                                        @if ($answer->isFile())
                                            <p class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
                                                {{ $answer->file_name }}
                                            </p>
                                        @else
                                            <p class="text-sm text-zinc-900 dark:text-zinc-100 whitespace-pre-line">
                                                {{ $answer->answer_text ?: '-' }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($answer->isFile())
                                        <flux:button size="xs" variant="primary" icon="arrow-down-tray" :href="route('admin.applications.file', [$application, $answer])">
                                            Unduh Berkas
                                        </flux:button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-zinc-500">Tidak ada inputan tambahan pada lowongan ini.</p>
                    @endif
                </div>
            </div>

            <!-- Right: Job Info & Status Update -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Job Summary -->
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5 space-y-3">
                    <flux:heading size="md">Lowongan yang Dilamar</flux:heading>
                    <div>
                        <p class="font-semibold text-zinc-900 dark:text-white">{{ $application->jobListing?->title ?? '-' }}</p>
                        <p class="text-xs text-brand-blue dark:text-blue-400 font-semibold mt-0.5">{{ $application->jobListing?->partner?->name ?? '-' }}</p>
                        <p class="text-xs text-zinc-500 mt-1">{{ $application->jobListing?->location ?? '-' }}</p>
                    </div>
                    <div class="pt-2 border-t border-zinc-200 dark:border-zinc-700 text-xs text-emerald-700 dark:text-emerald-400 font-medium">
                        &#10003; Pelamar telah menyetujui konfirmasi persyaratan lowongan.
                    </div>
                </div>

                <!-- Review Form -->
                <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <flux:heading size="md">Review &amp; Status Lamaran</flux:heading>

                    <flux:select name="status" label="Status Seleksi" required>
                        @foreach (\App\Models\JobApplication::STATUSES as $st)
                            <option value="{{ $st }}" @selected(old('status', $application->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </flux:select>

                    <flux:textarea
                        name="admin_notes"
                        label="Catatan Admin (Tampil ke Pelamar)"
                        rows="4"
                        placeholder="Contoh: Lolos seleksi berkas. Jadwal psikotes/interview hari Senin pukul 09.00 WIB di kantor E-JOBS57."
                    >{{ old('admin_notes', $application->admin_notes) }}</flux:textarea>

                    @if ($application->reviewed_at)
                        <p class="text-xs text-zinc-500">
                            Terakhir diperbarui: {{ $application->reviewed_at->format('d/m/Y H:i') }}
                            @if ($application->reviewer)
                                oleh {{ $application->reviewer->name }}
                            @endif
                        </p>
                    @endif

                    <flux:button type="submit" variant="primary" class="w-full">
                        Simpan Status Lamaran
                    </flux:button>
                </form>

                <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" onsubmit="return confirm('Yakin ingin menghapus lamaran ini?');" class="rounded-xl border border-red-200 dark:border-red-900/50 bg-red-50/40 dark:bg-red-950/20 p-4">
                    @csrf
                    @method('DELETE')
                    <flux:button type="submit" variant="danger" class="w-full" size="sm">
                        Hapus Data Lamaran
                    </flux:button>
                </form>
            </div>
        </div>
    </div>
</x-layouts::app>

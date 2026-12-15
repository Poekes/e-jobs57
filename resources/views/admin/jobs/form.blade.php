<x-layouts::app :title="($isEdit ? 'Edit' : 'Tambah') . ' Lowongan Kerja — E-JOBS57'">
    <div class="flex flex-col gap-6 max-w-4xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">{{ $isEdit ? 'Edit Lowongan Kerja' : 'Tambah Lowongan Kerja' }}</flux:heading>
                <flux:text class="mt-1">Lengkapi informasi posisi, deskripsi pekerjaan, serta poin kualifikasi dan berkas lamaran.</flux:text>
            </div>
            <flux:button variant="ghost" icon="arrow-left" :href="route('admin.jobs.index')">
                Kembali
            </flux:button>
        </div>

        @if ($errors->any())
            <flux:callout variant="danger" icon="exclamation-circle" heading="Periksa kembali input Anda">
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </flux:callout>
        @endif

        <form
            method="POST"
            action="{{ $isEdit ? route('admin.jobs.update', $job) : route('admin.jobs.store') }}"
            class="space-y-6"
        >
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <!-- 1. Informasi Utama Lowongan -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5">
                <div>
                    <flux:heading size="lg">1. Informasi Utama Lowongan</flux:heading>
                    <flux:text class="text-xs mt-0.5">Data pokok posisi dan perusahaan yang tampil di halaman daftar lowongan.</flux:text>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <flux:input
                            name="title"
                            label="Nama Posisi / Judul Lowongan"
                            :value="old('title', $job->title)"
                            placeholder="Contoh: Operator Produksi Komponen Otomotif"
                            required
                        />
                    </div>

                    <div>
                        <flux:select name="partner_id" label="Perusahaan Mitra" required>
                            <option value="">-- Pilih Perusahaan Mitra --</option>
                            @foreach ($partners as $partner)
                                <option value="{{ $partner->id }}" @selected((string) old('partner_id', $job->partner_id) === (string) $partner->id)>
                                    {{ $partner->name }}
                                </option>
                            @endforeach
                        </flux:select>
                    </div>

                    <div>
                        <flux:input
                            name="location"
                            label="Lokasi Penempatan"
                            :value="old('location', $job->location)"
                            placeholder="Contoh: Cikarang, Jawa Barat"
                            required
                        />
                    </div>

                    <div>
                        <flux:select name="education_level" label="Pendidikan Minimal" required>
                            @foreach (['SMA/SMK', 'D3', 'S1', 'Semua Jurusan'] as $edu)
                                <option value="{{ $edu }}" @selected(old('education_level', $job->education_level) === $edu)>{{ $edu }}</option>
                            @endforeach
                        </flux:select>
                    </div>

                    <div>
                        <flux:input
                            name="education_text"
                            label="Detail Jurusan / Pendidikan"
                            :value="old('education_text', $job->education_text)"
                            placeholder="Contoh: SMA / SMK Semua Jurusan"
                            required
                        />
                    </div>

                    <div>
                        <flux:input
                            type="date"
                            name="deadline"
                            label="Batas Akhir Pendaftaran"
                            :value="old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '')"
                            required
                        />
                    </div>

                    <div>
                        <flux:select name="status" label="Status Lowongan" required>
                            <option value="Dibuka" @selected(old('status', $job->status) === 'Dibuka')>Dibuka (Aktif menerima lamaran)</option>
                            <option value="Ditutup" @selected(old('status', $job->status) === 'Ditutup')>Ditutup (Tidak aktif)</option>
                        </flux:select>
                    </div>

                    <div class="sm:col-span-2">
                        <flux:input
                            name="short_qualification"
                            label="Ringkasan Singkat Syarat (Tampil di Card Lowongan)"
                            :value="old('short_qualification', $job->short_qualification)"
                            placeholder="Contoh: Pria/Wanita usia 18–23 tahun, lulusan SMA/SMK sederajat, sehat jasmani & rohani."
                            required
                        />
                    </div>
                </div>
            </div>

            <!-- 2. Deskripsi Pekerjaan & Tombol Lamar -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
                <div>
                    <flux:heading size="lg">2. Deskripsi Pekerjaan &amp; Tombol Pendaftaran</flux:heading>
                    <flux:text class="text-xs mt-0.5">
                        Jelaskan tugas pekerjaan dan gunakan tombol <strong>+ Tombol Lamar</strong> atau <strong>+ Sisipkan Link</strong> di toolbar untuk menaruh tombol/link pendaftaran.
                    </flux:text>
                </div>

                <x-admin.description-editor
                    name="description"
                    :value="old('description', $job->description)"
                />
            </div>

            <!-- 3. Rincian Kualifikasi & Kelengkapan Berkas -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-6">
                <div>
                    <flux:heading size="lg">3. Daftar Kualifikasi &amp; Berkas Lamaran</flux:heading>
                    <flux:text class="text-xs mt-0.5">Tambahkan poin satu per satu agar tampil rapi sebagai daftar centang di halaman detail lowongan.</flux:text>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <x-admin.list-repeater
                        name="qualifications"
                        label="Rincian Kualifikasi"
                        helper="Setiap kotak input menjadi 1 poin kualifikasi."
                        add-label="Tambah Kualifikasi"
                        placeholder="Contoh: Pria / Wanita, usia 18 – 23 tahun"
                        :items="$job->qualifications ?? []"
                    />

                    <x-admin.list-repeater
                        name="documents"
                        label="Kelengkapan Berkas Lamaran"
                        helper="Setiap kotak input menjadi 1 item berkas lamaran."
                        add-label="Tambah Berkas"
                        placeholder="Contoh: Daftar Riwayat Hidup (CV) terbaru"
                        :items="$job->documents ?? []"
                    />
                </div>
            </div>

            @if ($isEdit)
                <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-5">
                    <flux:input
                        name="slug"
                        label="Alamat URL Lowongan (Slug — Opsional)"
                        :value="old('slug', $job->slug)"
                        placeholder="otomatis-dari-judul-jika-kosong"
                    />
                </div>
            @endif

            <!-- 4. Formulir & Syarat Inputan Pelamar -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5">
                <div>
                    <flux:heading size="lg">4. Formulir &amp; Custom Inputan Pelamar di Website</flux:heading>
                    <flux:text class="text-xs mt-0.5">
                        Atur syarat dan kolom input tambahan yang harus diisi pelamar saat melamar lowongan ini melalui website.
                    </flux:text>
                </div>

                <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50 p-4">
                    <input type="hidden" name="accepts_online_applications" value="0">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="accepts_online_applications"
                            value="1"
                            @checked((bool) old('accepts_online_applications', $job->accepts_online_applications ?? true))
                            class="mt-0.5 rounded border-zinc-300 text-brand-blue focus:ring-brand-blue"
                        >
                        <div>
                            <span class="block text-sm font-semibold text-zinc-900 dark:text-zinc-100">Aktifkan Pendaftaran Langsung di Website</span>
                            <span class="block text-xs text-zinc-500 dark:text-zinc-400">
                                Jika aktif, pelamar yang memiliki akun dapat langsung melamar dan mengunggah berkas di halaman detail lowongan.
                            </span>
                        </div>
                    </label>
                </div>

                <div>
                    <flux:textarea
                        name="application_instructions"
                        label="Instruksi / Syarat Khusus Pendaftaran (Opsional)"
                        rows="2"
                        placeholder="Contoh: Pelamar wajib mengunggah CV PDF dan siap mengikuti tes tertulis di kantor E-JOBS57 Bumiayu."
                    >{{ old('application_instructions', $job->application_instructions) }}</flux:textarea>
                </div>

                <x-admin.application-fields-builder
                    :fields="$customFields ?? []"
                    :default-template="$defaultTemplateFields ?? []"
                    :show-template-button="true"
                />
            </div>

            <div class="flex items-center justify-end gap-3">
                <flux:button variant="ghost" :href="route('admin.jobs.index')">Batal</flux:button>
                <flux:button variant="primary" type="submit">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>

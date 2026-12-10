@php
    $docPath = $settings['legal_document_path'] ?? '';
    $docUrl = \App\Models\SiteSetting::resolveDocumentUrl($docPath);
    $isPdf = $docUrl !== null && str_ends_with(strtolower($docPath), '.pdf');
@endphp

<x-layouts::app title="Pengaturan Legalitas & Kontak — E-JOBS57">
    <div class="flex flex-col gap-6 max-w-4xl">
        <div>
            <flux:heading size="xl">Legalitas &amp; Kontak Perusahaan</flux:heading>
            <flux:text class="mt-1">Unggah dokumen surat legalitas (gambar atau PDF) serta kelola informasi kontak website.</flux:text>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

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
            enctype="multipart/form-data"
            action="{{ route('admin.settings.update') }}"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            <!-- Legalitas Upload Card (Gambar atau PDF) -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5">
                <div>
                    <flux:heading size="lg">Dokumen Surat Legalitas</flux:heading>
                    <flux:text class="text-sm mt-1">Format yang didukung: Gambar (JPG, JPEG, PNG, WEBP) atau PDF (maksimal 10 MB).</flux:text>
                </div>

                @if ($docUrl)
                    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50 p-4 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                Dokumen Saat Ini ({{ $isPdf ? 'PDF' : 'Gambar' }})
                            </span>
                            <div class="flex items-center gap-4">
                                <a href="{{ $docUrl }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-brand-blue hover:underline">
                                    Buka File
                                </a>
                                <label class="inline-flex items-center gap-1.5 text-xs text-red-600 dark:text-red-400">
                                    <input type="checkbox" name="remove_legal_document" value="1" class="rounded border-zinc-300">
                                    <span>Hapus dokumen</span>
                                </label>
                            </div>
                        </div>

                        @if ($isPdf)
                            <div class="flex items-center gap-3 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 p-4">
                                <flux:icon.document-text class="size-8 text-brand-red shrink-0" />
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-white truncate">{{ basename($docPath) }}</p>
                                    <p class="text-xs text-zinc-500">Dokumen PDF siap ditampilkan di halaman Legalitas.</p>
                                </div>
                            </div>
                        @else
                            <div class="max-w-xs rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-white">
                                <img src="{{ $docUrl }}" alt="Surat Legalitas Saat Ini" class="w-full h-auto object-contain">
                            </div>
                        @endif
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-zinc-800 dark:text-zinc-100 mb-2">
                        Unggah Surat Legalitas Baru (Gambar / PDF)
                    </label>
                    <input
                        type="file"
                        name="legal_document"
                        accept=".png,.jpg,.jpeg,.webp,.pdf,application/pdf,image/*"
                        class="block w-full text-sm text-zinc-600 dark:text-zinc-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-700 dark:file:text-zinc-200 hover:file:bg-zinc-200"
                    >
                </div>
            </div>

            <!-- Kontak Card -->
            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5">
                <div>
                    <flux:heading size="lg">Informasi Kontak &amp; Media Sosial</flux:heading>
                    <flux:text class="text-sm mt-1">Kosongkan kolom yang tidak ingin ditampilkan pada website.</flux:text>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <flux:input name="contact_address" label="Alamat Kantor" :value="old('contact_address', $settings['contact_address'])" />
                    </div>
                    <flux:input name="contact_phone" label="Telepon Kantor" :value="old('contact_phone', $settings['contact_phone'])" />
                    <flux:input name="contact_hours" label="Jam Operasional" :value="old('contact_hours', $settings['contact_hours'])" />
                    <flux:input type="email" name="contact_email" label="Email Resmi" :value="old('contact_email', $settings['contact_email'])" />
                    <flux:input type="url" name="maps_embed_url" label="URL Embed Google Maps" :value="old('maps_embed_url', $settings['maps_embed_url'])" />
                    <flux:input type="url" name="social_instagram" label="URL Instagram" :value="old('social_instagram', $settings['social_instagram'])" placeholder="https://instagram.com/..." />
                    <flux:input type="url" name="social_facebook" label="URL Facebook" :value="old('social_facebook', $settings['social_facebook'])" placeholder="https://facebook.com/..." />
                    <flux:input type="url" name="social_tiktok" label="URL TikTok" :value="old('social_tiktok', $settings['social_tiktok'])" placeholder="https://tiktok.com/@..." />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <flux:button variant="primary" type="submit">
                    Simpan Pengaturan
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>

<x-layouts::app title="Template Inputan Pelamar Default — E-JOBS57">
    <div class="flex flex-col gap-6 max-w-4xl">
        <div class="flex items-center justify-between gap-4">
            <div>
                <flux:heading size="xl">Template Inputan Pelamar Default</flux:heading>
                <flux:text class="mt-1">
                    Atur daftar kolom input &amp; persyaratan default yang otomatis muncul saat Anda membuat lowongan baru atau menekan tombol "Muat Template Default".
                </flux:text>
            </div>
            <flux:button variant="ghost" icon="arrow-left" :href="route('admin.applications.index')">
                Kembali
            </flux:button>
        </div>

        @if (session('status'))
            <flux:callout variant="success" icon="check-circle" :heading="session('status')" />
        @endif

        <form method="POST" action="{{ route('admin.application-template.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-5">
                <x-admin.application-fields-builder :fields="$fields" />
            </div>

            <div class="flex items-center justify-end gap-3">
                <flux:button variant="primary" type="submit">
                    Simpan Template Default
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::app>

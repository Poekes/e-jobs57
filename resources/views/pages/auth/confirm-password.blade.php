<x-layouts::auth title="Konfirmasi Password">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Konfirmasi Password"
            description="Area ini dilindungi. Silakan masukkan password Anda untuk melanjutkan."
        />

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-5">
            @csrf

            <flux:input
                name="password"
                label="Password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                viewable
            />

            <flux:button variant="primary" type="submit" class="w-full font-semibold" data-test="confirm-password-button">
                Konfirmasi
            </flux:button>
        </form>
    </div>
</x-layouts::auth>

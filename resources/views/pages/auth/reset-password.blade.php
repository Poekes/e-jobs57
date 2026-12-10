<x-layouts::auth title="Reset Password">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Reset Password"
            description="Silakan masukkan password baru untuk akun admin Anda."
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-5">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <flux:input
                name="email"
                value="{{ request('email') }}"
                label="Alamat Email"
                type="email"
                required
                autocomplete="email"
            />

            <flux:input
                name="password"
                label="Password Baru"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Masukkan password baru"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:input
                name="password_confirmation"
                label="Konfirmasi Password"
                type="password"
                required
                autocomplete="new-password"
                placeholder="Ulangi password baru"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <flux:button type="submit" variant="primary" class="w-full font-semibold" data-test="reset-password-button">
                Simpan Password Baru
            </flux:button>
        </form>
    </div>
</x-layouts::auth>

<x-layouts::auth title="Lupa Password">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Lupa Password"
            description="Masukkan email admin Anda untuk menerima tautan reset password."
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                label="Alamat Email"
                type="email"
                required
                autofocus
                placeholder="admin@e-jobs57.com"
            />

            <flux:button variant="primary" type="submit" class="w-full font-semibold" data-test="email-password-reset-link-button">
                Kirim Tautan Reset Password
            </flux:button>
        </form>

        <div class="text-center text-sm text-slate-500 dark:text-zinc-400">
            <span>Kembali ke halaman</span>
            <flux:link :href="route('login')" class="text-brand-blue font-semibold" wire:navigate>Login Admin</flux:link>
        </div>
    </div>
</x-layouts::auth>

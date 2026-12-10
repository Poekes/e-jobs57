<x-layouts::auth title="Login Admin">
    <div class="flex flex-col gap-6">
        <x-auth-header
            title="Masuk ke Admin Panel"
            description="Masukkan email dan password admin E-JOBS57 untuk mengelola konten website."
        />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Email Address -->
            <flux:input
                name="email"
                label="Alamat Email"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="admin@e-jobs57.com"
            />

            <!-- Password -->
            <div class="relative">
                <flux:input
                    name="password"
                    label="Password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    viewable
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute top-0 text-xs sm:text-sm end-0 text-brand-blue hover:text-brand-red" :href="route('password.request')" wire:navigate>
                        Lupa password?
                    </flux:link>
                @endif
            </div>

            <!-- Remember Me -->
            <flux:checkbox name="remember" label="Ingat saya" :checked="old('remember')" />

            <div class="pt-1">
                <flux:button variant="primary" type="submit" class="w-full font-semibold" data-test="login-button">
                    Masuk ke Dashboard
                </flux:button>
            </div>
        </form>
    </div>
</x-layouts::auth>

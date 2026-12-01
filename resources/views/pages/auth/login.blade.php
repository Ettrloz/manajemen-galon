<x-layouts::auth.galon :title="__('Masuk')">
    <div
        x-data="{
            email: @js(old('email', '')),
            password: ''
        }"
        class="flex flex-col gap-6"
    >
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ __('Masuk ke Akun Admin') }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Silakan masuk untuk mengelola depot galon.') }}</p>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <flux:input
                name="email"
                :label="__('Email')"
                x-model="email"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="nama@email.com"
            />

            <flux:input
                name="password"
                x-model="password"
                type="password"
                :label="__('Password')"
                required
                autocomplete="current-password"
                :placeholder="__('Masukkan password')"
                viewable
            />

            <flux:checkbox name="remember" :label="__('Ingat saya')" :checked="old('remember', true)" />

            <flux:button variant="primary" type="submit" class="w-full justify-center" data-test="login-button">
                {{ __('Masuk') }}
            </flux:button>
        </form>
    </div>
</x-layouts::auth.galon>
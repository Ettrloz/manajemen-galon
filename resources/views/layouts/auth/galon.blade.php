<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-sky-600 via-sky-500 to-cyan-400 font-sans antialiased dark:from-slate-950 dark:via-slate-900 dark:to-slate-800">
        <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -left-24 -top-24 size-96 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 -right-24 size-[28rem] rounded-full bg-white/10"></div>
        </div>

        <main class="relative flex min-h-screen w-full items-center justify-center p-4">
            <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl shadow-sky-900/10 sm:p-10 dark:bg-slate-900 dark:shadow-slate-950/40 dark:ring-1 dark:ring-slate-800">
                <a href="{{ route('home') }}" wire:navigate class="mb-8 flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-xl bg-sky-600 text-white dark:bg-sky-500">
                        <x-galon-logo class="size-6" />
                    </span>
                    <span class="leading-tight">
                        <span class="block text-base font-bold text-slate-900 dark:text-slate-100">Manajemen Galon</span>
                        <span class="block text-xs text-slate-500 dark:text-slate-400">Penjualan &amp; Antar Galon</span>
                    </span>
                </a>

                {{ $slot }}
            </div>
        </main>

        @persist('toast')
            <flux:toast.group class="!bottom-auto !right-4 !top-4">
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

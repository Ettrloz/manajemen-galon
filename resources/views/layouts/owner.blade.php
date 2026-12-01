<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:pl-64">
            <div
                x-show="sidebarOpen"
                x-on:click="sidebarOpen = false"
                class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden dark:bg-slate-950/70"
                style="display: none"
            ></div>

            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-40 flex h-screen w-64 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-100 px-5 dark:border-slate-800">
                    <span class="grid size-9 place-items-center rounded-lg bg-sky-600 text-white dark:bg-sky-500">
                        <x-galon-logo class="size-5" />
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-bold text-slate-900 dark:text-slate-100">Manajemen Galon</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Panel Pemilik</p>
                    </div>
                </div>

                @php
                    $menu = [
                        ['route' => 'owner.dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
                        ['route' => 'owner.stok-masuk', 'label' => 'Mutasi Stok', 'icon' => 'archive-box'],
                        ['route' => 'owner.transaksi', 'label' => 'Transaksi', 'icon' => 'currency-dollar'],
                        ['route' => 'owner.pelanggan', 'label' => 'Pelanggan', 'icon' => 'users'],
                        ['route' => 'owner.jadwal-kirim', 'label' => 'Jadwal Kirim', 'icon' => 'truck'],
                        ['route' => 'profile.edit', 'label' => 'Pengaturan', 'icon' => 'cog'],
                    ];
                @endphp

                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4 text-sm" aria-label="Navigasi pemilik">
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">Menu Utama</p>
                    @foreach ($menu as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            wire:navigate
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ request()->routeIs($item['route']) ? 'bg-sky-50 text-sky-700 font-semibold dark:bg-sky-950 dark:text-sky-300' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100' }}"
                        >
                            <flux:icon :name="$item['icon']" class="size-[18px] shrink-0" />
                            <span>{{ $item['label'] }}</span>
                            @if ($item['route'] === 'owner.jadwal-kirim' && $pendingOrders > 0)
                                <span class="ml-auto rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-900 dark:text-amber-300">{{ $pendingOrders }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="shrink-0 border-t border-slate-100 p-3 dark:border-slate-800">
                    <div class="flex items-center gap-3 rounded-lg p-2">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-cyan-100 text-sm font-semibold text-cyan-700 dark:bg-cyan-900 dark:text-cyan-300">
                            {{ auth()->user()->initials() }}
                        </span>
                        <div class="min-w-0 flex-1 leading-tight">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ auth()->user()->nama }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Pemilik</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-md p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600 dark:text-slate-400 dark:hover:bg-red-950 dark:hover:text-red-300" aria-label="Keluar">
                                <flux:icon name="arrow-right-start-on-rectangle" class="size-[18px]" />
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8 dark:border-slate-800 dark:bg-slate-900">
                <button
                    type="button"
                    x-on:click="sidebarOpen = true"
                    class="-ml-2 rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800"
                    aria-label="Buka menu"
                >
                    <flux:icon name="bars-2" class="size-5" />
                </button>

                <div class="ml-auto flex items-center gap-2">
                    <span
                        x-data="{
                            formatted: {{ Js::from(\App\Support\Format::tanggalLengkap(now())) }},
                            timer: null,
                            init() {
                                this.formatted = this.format(new Date());
                                this.timer = setInterval(() => {
                                    this.formatted = this.format(new Date());
                                }, 1000);
                            },
                            destroy() {
                                clearInterval(this.timer);
                            },
                            format(date) {
                                const parts = new Intl.DateTimeFormat(this.$el.dataset.locale, {
                                    timeZone: this.$el.dataset.timezone,
                                    day: '2-digit',
                                    month: 'short',
                                    year: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hourCycle: 'h23',
                                }).formatToParts(date);
                                const values = {};

                                parts.forEach((part) => {
                                    values[part.type] = part.value;
                                });

                                return `${values.day} ${values.month} ${values.year}, ${values.hour}:${values.minute}`;
                            },
                        }"
                        x-text="formatted"
                        data-locale="{{ app()->getLocale() }}"
                        data-timezone="{{ config('app.timezone') }}"
                        class="hidden text-sm text-slate-500 md:inline dark:text-slate-400"
                    >{{ \App\Support\Format::tanggalLengkap(now()) }}</span>
                    <flux:dropdown x-data align="end">
                        <flux:button variant="subtle" square aria-label="Preferred color scheme">
                            <flux:icon.sun x-show="$flux.appearance === 'light'" variant="mini" class="text-zinc-500 dark:text-white" />
                            <flux:icon.moon x-show="$flux.appearance === 'dark'" variant="mini" class="text-zinc-500 dark:text-white" />
                            <flux:icon.moon x-show="$flux.appearance === 'system' && $flux.dark" variant="mini" />
                            <flux:icon.sun x-show="$flux.appearance === 'system' && ! $flux.dark" variant="mini" />
                        </flux:button>
                        <flux:menu>
                            <flux:menu.item icon="sun" x-on:click="$flux.appearance = 'light'">Terang</flux:menu.item>
                            <flux:menu.item icon="moon" x-on:click="$flux.appearance = 'dark'">Gelap</flux:menu.item>
                            <flux:menu.item icon="computer-desktop" x-on:click="$flux.appearance = 'system'">Sistem</flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                {{ $slot }}
            </main>
        </div>

        @persist('toast')
            <flux:toast.group class="!bottom-auto !right-4 !top-4">
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>

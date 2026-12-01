<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        @php
            $items = [
                ['route' => 'profile.edit', 'label' => 'Profil'],
                ['route' => 'security.edit', 'label' => 'Keamanan'],
                ['route' => 'appearance.edit', 'label' => 'Tampilan'],
            ];
        @endphp

        <nav class="space-y-1" aria-label="Navigasi pengaturan">
            @foreach ($items as $item)
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    class="block rounded-lg px-3 py-2 text-sm transition {{ request()->routeIs($item['route']) ? 'bg-sky-50 font-semibold text-sky-700 dark:bg-sky-950 dark:text-sky-300' : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-slate-100' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        <flux:heading>{{ $heading ?? '' }}</flux:heading>
        <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>

@props([
    'sidebar' => false,
])

@php
    $name = 'Manajemen Galon';
@endphp

@if ($sidebar)
    <flux:sidebar.brand :name="$name" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-lg bg-sky-600 text-white dark:bg-sky-500">
            <x-galon-logo class="size-5" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="$name" {{ $attributes->merge(['class' => 'dark:text-slate-100']) }}>
        <x-slot name="logo" class="flex aspect-square size-9 items-center justify-center rounded-lg bg-sky-600 text-white dark:bg-sky-500">
            <x-galon-logo class="size-5" />
        </x-slot>
    </flux:brand>
@endif

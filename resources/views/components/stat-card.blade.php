@props([
    'label',
    'value',
    'hint' => '',
    'icon' => null,
    'href' => null,
    'tone' => 'sky',
])

@php
    $tones = [
        'sky' => 'bg-sky-50 text-sky-600 dark:bg-sky-950 dark:text-sky-300',
        'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300',
        'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-950 dark:text-amber-300',
        'indigo' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300',
    ];
@endphp

<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 transition hover:border-sky-200 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-800']) }}>
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $value }}</p>
            @if ($hint !== '')
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        @if ($icon !== null)
            <span class="grid size-9 shrink-0 place-items-center rounded-lg {{ $tones[$tone] ?? $tones['sky'] }}">
                <flux:icon :name="$icon" class="size-[18px]" />
            </span>
        @endif
    </div>
    </{{ $href ? 'a' : 'div' }}>

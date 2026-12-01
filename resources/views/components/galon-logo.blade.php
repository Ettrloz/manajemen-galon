@props(['class' => 'size-8'])

<span {{ $attributes->merge(['class' => 'inline-flex dark:text-slate-100 '.$class]) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 2.5c3.6 4.2 6.5 7.7 6.5 11a6.5 6.5 0 0 1-13 0c0-3.3 2.9-6.8 6.5-11Z" />
        <path d="M8.8 14.2a3.2 3.2 0 0 0 3.2 3.2" />
    </svg>
</span>

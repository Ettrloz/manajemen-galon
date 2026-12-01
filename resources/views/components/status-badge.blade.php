@props([
    'label',
    'class' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold '.$class]) }}>
    {{ $label }}
</span>

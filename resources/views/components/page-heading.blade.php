@props(['title', 'description' => '', 'action' => null])

<div {{ $attributes->merge(['class' => 'flex flex-wrap']) }}>
	<div>
	        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $title }}</h1>
        	@if ($description !== '')
            		<p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
        	@endif
	</div>
    @if ($action !== null)
	<div class="ml-auto flex items-center gap-4">
        	{{ $action }}
	</div>
    @endif
</div>

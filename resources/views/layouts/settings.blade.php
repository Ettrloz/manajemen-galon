@php
    use App\Enums\UserRole;

    $isOwner = auth()->user()?->role === UserRole::Admin;
@endphp

@if ($isOwner)
    @include('layouts::owner', ['slot' => $slot, 'title' => $title ?? null])
@endif
@props([
    'user' => null,
    'fallback' => '?',
])

@php
    $avatarUrl = $user?->avatarUrl();
    $initials = $user?->initials() ?? $fallback;
@endphp

@if ($avatarUrl)
    <img
        src="{{ $avatarUrl }}"
        alt="{{ $user?->name ?? 'User avatar' }}"
        {{ $attributes->merge(['class' => 'shrink-0 object-cover']) }}
    >
@else
    <span {{ $attributes->merge(['class' => 'grid shrink-0 place-items-center font-bold']) }}>
        {{ $initials }}
    </span>
@endif

@props([
    'user' => null,
    'size' => 'h-10 w-10',
    'rounded' => 'rounded-full',
])

@php
    $avatar = $user?->primaryMedia('avatar');
    $initial = $user?->name ? strtoupper(substr($user->name, 0, 1)) : '?';
@endphp

@if($avatar)
    <img
        src="{{ $avatar->getUrl() }}"
        alt="{{ $user->name }}"
        class="{{ $size }} {{ $rounded }} object-cover"
    >
@else
    <span class="{{ $size }} {{ $rounded }} inline-flex items-center justify-center bg-gray-200 text-sm font-semibold text-gray-600">
        {{ $initial }}
    </span>
@endif

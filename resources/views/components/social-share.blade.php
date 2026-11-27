@props([
    'url' => null,
    'title' => null,
])

@php
    $shareUrl = urlencode($url ?? request()->fullUrl());
    $shareTitle = urlencode($title ?? config('seo.site_name', config('app.name')));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 text-sm text-gray-500']) }}>
    <span>Share:</span>
    <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
       target="_blank" rel="noopener noreferrer" class="hover:text-gray-900">X</a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
       target="_blank" rel="noopener noreferrer" class="hover:text-gray-900">Facebook</a>
    <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}"
       target="_blank" rel="noopener noreferrer" class="hover:text-gray-900">WhatsApp</a>
</div>

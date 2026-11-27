@extends('layouts.public')

@section('title', 'Articles tagged: '.$tag->name)
@section('meta_description', 'Articles tagged "'.$tag->name.'" on '.config('seo.site_name'))
@section('canonical', $posts->currentPage() > 1 ? $posts->url($posts->currentPage()) : route('blog.tag', $tag->slug))
@section('og_title', 'Articles tagged: '.$tag->name)
@section('og_description', 'Read all articles tagged "'.$tag->name.'".')
@section('og_url', route('blog.tag', $tag->slug))

@push('meta')
    @php
        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $tag->name, 'item' => route('blog.tag', $tag->slug)],
            ],
        ];
    @endphp

    <x-json-ld :data="$breadcrumb" />
@endpush

@section('content')
    <div class="mb-8">
        <a href="{{ route('blog.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-900">
            &larr; Back to all posts
        </a>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-gray-900">
            Articles tagged: <span class="text-gray-500">{{ $tag->name }}</span>
        </h1>
    </div>

    @if($posts->count() > 0)
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                @include('blog.partials.card', [
                    'post' => $post,
                    'publishedTagIds' => $publishedTagIds,
                ])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    @endif

    <div class="mt-10">
        @include('blog.partials.newsletter-form')
    </div>
@endsection

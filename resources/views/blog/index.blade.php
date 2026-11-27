@extends('layouts.public')

@section('title', 'Blog')
@section('meta_description', 'News, insights and updates from '.config('seo.site_name'))
@section('canonical', $posts->currentPage() > 1 ? $posts->url($posts->currentPage()) : route('blog.index'))
@section('og_title', 'Blog - '.config('seo.site_name'))
@section('og_description', 'News, insights and updates from '.config('seo.site_name'))
@section('og_url', route('blog.index'))

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Blog</h1>
            <p class="mt-2 text-gray-600">News, insights and updates from the team.</p>
        </div>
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
    @else
        <div class="rounded-xl border border-gray-200 bg-white p-12 text-center text-gray-500">
            No posts published yet.
        </div>
    @endif

    <div class="mt-10">
        @include('blog.partials.newsletter-form')
    </div>
@endsection

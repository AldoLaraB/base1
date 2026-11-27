@extends('layouts.public')

@section('title', $post->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->content), 160))
@section('meta_robots', $post->isPublic() ? 'index,follow' : 'noindex,nofollow')
@section('canonical', route('blog.show', $post->slug))
@section('og_title', $post->title)
@section('og_description', \Illuminate\Support\Str::limit(strip_tags($post->content), 160))
@section('og_type', 'article')
@section('og_url', route('blog.show', $post->slug))
@section('og_image', $post->cover_url ?? asset(config('seo.logo', 'favicon.ico')))
@section('og_image_alt', $post->title)

@push('meta')
    @if($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    @endif
    @if($post->updated_at)
        <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    @endif
    @if($post->user)
        <meta property="article:author" content="{{ $post->user->name }}">
    @endif
    <meta property="article:section" content="Blog">
    @foreach($post->tags as $tag)
        <meta property="article:tag" content="{{ $tag->name }}">
    @endforeach

    @php
        $canonicalUrl = route('blog.show', $post->slug);
        $postImage = $post->cover_url ?? asset(config('seo.logo', 'favicon.ico'));
        $siteName = config('seo.site_name', config('app.name'));

        $blogPosting = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonicalUrl],
            'headline' => $post->title,
            'description' => \Illuminate\Support\Str::limit(strip_tags($post->content), 160),
            'image' => [$postImage],
            'datePublished' => optional($post->published_at)->toAtomString(),
            'dateModified' => optional($post->updated_at)->toAtomString(),
            'author' => $post->user
                ? ['@type' => 'Person', 'name' => $post->user->name]
                : ['@type' => 'Organization', 'name' => $siteName],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $siteName,
                'logo' => ['@type' => 'ImageObject', 'url' => asset(config('seo.logo', 'favicon.ico'))],
            ],
            'articleSection' => 'Blog',
            'inLanguage' => 'en',
        ];

        if ($post->tags->isNotEmpty()) {
            $blogPosting['keywords'] = $post->tags->pluck('name')->all();
        }

        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => $canonicalUrl],
            ],
        ];
    @endphp

    <x-json-ld :data="$blogPosting" />
    <x-json-ld :data="$breadcrumb" />
@endpush

@section('content')
    <article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @if($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="w-full object-cover">
        @endif

        <div class="p-6 sm:p-8">
            @if(! $post->isPublic())
                <div class="mb-4 rounded-lg bg-yellow-50 px-4 py-3 text-sm text-yellow-800">
                    This post is not published yet. Only administrators can preview it.
                </div>
            @endif

            @if($post->tags->count() > 0)
                <div class="mb-4 flex flex-wrap gap-2">
                    @foreach($post->tags as $tag)
                        @if(in_array($tag->id, $publishedTagIds ?? [], true))
                            <a href="{{ route('blog.tag', $tag->slug) }}"
                               class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-200">
                                {{ $tag->name }}
                            </a>
                        @else
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">
                                {{ $tag->name }}
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif

            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ $post->title }}</h1>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-5 text-sm text-gray-500">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$post->user" />
                    <div>
                        <p class="font-medium text-gray-900">{{ $post->user?->name ?? 'Deleted user' }}</p>
                        <p>{{ $post->published_at?->format('F d, Y') ?? 'Not published' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <span>{{ $post->views }} views</span>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.blog.edit', $post) }}" class="font-medium text-gray-700 hover:text-gray-900">
                                Edit
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="prose prose-lg mt-6 max-w-none">
                {!! $post->content_html !!}
            </div>

            <div class="mt-8 flex items-center justify-between border-t border-gray-200 pt-5">
                <x-social-share :url="route('blog.show', $post->slug)" :title="$post->title" />
            </div>
        </div>
    </article>

    <section id="comments" class="mt-8 rounded-xl border border-gray-200 bg-white p-6">
        <h2 class="text-lg font-bold text-gray-900">
            Comments ({{ $post->approvedComments->count() }})
        </h2>

        @auth
            <form method="POST" action="{{ route('blog.comments.store', $post->slug) }}" class="mt-4">
                @csrf
                <label for="comment-content" class="sr-only">Comment</label>
                <textarea
                    id="comment-content"
                    name="content"
                    rows="4"
                    required
                    placeholder="Write your comment..."
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900"
                >{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="mt-3 rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                    Post comment
                </button>
            </form>
        @else
            <p class="mt-4 rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-600">
                <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:underline">Log in</a>
                to leave a comment.
            </p>
        @endauth

        <div class="mt-6 space-y-4">
            @forelse($post->approvedComments as $comment)
                <div class="border-b border-gray-100 pb-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <x-avatar :user="$comment->user" size="h-8 w-8" />
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $comment->user?->name ?? 'Deleted user' }}</p>
                                <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        @can('delete', $comment)
                            <form method="POST" action="{{ route('blog.comments.destroy', $comment) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </div>

                    <p class="mt-3 text-sm text-gray-700">{{ $comment->content }}</p>
                </div>
            @empty
                <p class="py-4 text-center text-sm text-gray-500">
                    No comments yet. Be the first to comment!
                </p>
            @endforelse
        </div>
    </section>

    <div class="mt-10">
        @include('blog.partials.newsletter-form')
    </div>
@endsection

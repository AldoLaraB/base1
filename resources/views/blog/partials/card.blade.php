@php
    $tagIds = $publishedTagIds ?? [];
@endphp

<article class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
    <a href="{{ route('blog.show', $post->slug) }}" class="block">
        @if($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="h-48 w-full object-cover">
        @else
            <div class="flex h-48 w-full items-center justify-center bg-gradient-to-br from-gray-900 to-gray-600">
                <span class="text-3xl font-bold text-white/80">Blog</span>
            </div>
        @endif
    </a>

    <div class="p-5">
        @if($post->tags->count() > 0)
            <div class="mb-3 flex flex-wrap gap-2">
                @foreach($post->tags->take(3) as $tag)
                    @if(in_array($tag->id, $tagIds, true))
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

        <a href="{{ route('blog.show', $post->slug) }}" class="block">
            <h2 class="text-xl font-bold text-gray-900 hover:text-gray-600">{{ $post->title }}</h2>
        </a>

        <p class="mt-2 line-clamp-3 text-sm text-gray-600">
            {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}
        </p>

        <div class="mt-4 flex items-center justify-between gap-3 text-xs text-gray-500">
            <div class="flex min-w-0 items-center gap-2">
                <x-avatar :user="$post->user" size="h-6 w-6" />
                <span class="truncate">{{ $post->user?->name ?? 'Deleted user' }}</span>
            </div>

            <div class="flex shrink-0 items-center gap-3">
                <span>{{ $post->published_at?->format('M d, Y') }}</span>
                <span>{{ $post->views }} views</span>
                @if(($post->comments_count ?? 0) > 0)
                    <span>{{ $post->comments_count }} comments</span>
                @endif
            </div>
        </div>
    </div>
</article>

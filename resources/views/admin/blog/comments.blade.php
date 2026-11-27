<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Comments for "{{ $post->title }}"
                </h2>
                <a href="{{ route('admin.blog.index') }}" class="mt-1 inline-block text-sm text-gray-500 hover:text-gray-900">
                    &larr; Back to posts
                </a>
            </div>

            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                View post &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="mb-6 text-sm text-gray-500">
                    {{ $comments->count() }} comment(s). Hidden comments are not shown on the public post.
                </p>

                <div class="space-y-4">
                    @forelse($comments as $comment)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <x-avatar :user="$comment->user" size="h-8 w-8" />
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $comment->user?->name ?? 'Deleted user' }}</p>
                                        <p class="text-xs text-gray-500">{{ $comment->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if($comment->is_approved)
                                        <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Visible</span>
                                    @else
                                        <span class="rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">Hidden</span>
                                    @endif

                                    <form method="POST" action="{{ route('admin.blog.comments.toggle', $comment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-medium text-gray-600 hover:text-gray-900">
                                            {{ $comment->is_approved ? 'Hide' : 'Approve' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.blog.comments.destroy', $comment) }}"
                                          onsubmit="return confirm('Delete this comment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <p class="mt-3 text-sm text-gray-700">{{ $comment->content }}</p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-gray-500">No comments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

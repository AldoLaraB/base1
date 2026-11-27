<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Blog posts
                </h2>
                <p class="mt-1 text-sm text-gray-500">Create, edit and publish blog posts.</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('admin.blog.create') }}" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                    New post
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Title</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Author</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Views</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Comments</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Created</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($posts as $post)
                                <tr>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="font-medium text-gray-900 hover:underline">
                                            {{ $post->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($post->status === \App\Enums\PostStatus::Published)
                                            <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800">Published</span>
                                        @else
                                            <span class="rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $post->user?->name ?? 'Deleted user' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $post->views }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.blog.comments.index', $post) }}" class="text-gray-600 hover:underline">
                                            {{ $post->comments_count }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $post->created_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.blog.edit', $post) }}" class="font-medium text-gray-700 hover:text-gray-900">Edit</a>
                                            <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">No posts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>

            <div class="mt-8">
                <a href="{{ route('admin.blog.newsletter.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                    Manage newsletter subscribers &rarr;
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

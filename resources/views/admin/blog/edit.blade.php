<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit post: {{ $post->title }}
            </h2>

            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                View post &rarr;
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                @include('admin.blog.partials.form', ['post' => $post, 'tagsString' => $tagsString])
            </div>
        </div>
    </div>
</x-app-layout>

@php
    $editing = isset($post);
    $coverUrl = $editing ? $post->cover_url : null;
@endphp

<form method="POST"
      action="{{ $editing ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if($editing)
        @method('PUT')
    @endif

    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                      :value="old('title', $post->title ?? '')" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="cover_image" value="Cover image" />

        @if($coverUrl)
            <div class="mb-3">
                <img src="{{ $coverUrl }}" alt="{{ $post->title }}" class="h-32 w-48 rounded-lg object-cover">
                <p class="mt-1 text-xs text-gray-500">Current cover image</p>
            </div>
        @endif

        <input id="cover_image" name="cover_image" type="file"
               accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
               class="mt-1 block w-full rounded-lg border border-gray-300 p-2 text-sm">
        <p class="mt-1 text-xs text-gray-500">JPEG, PNG, GIF or WebP. Max 10 MB. Stored as WebP.</p>
        <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tags" value="Tags" />
        <x-text-input id="tags" name="tags" type="text" class="mt-1 block w-full"
                      :value="old('tags', $tagsString ?? '')"
                      placeholder="news, market, tutorial" />
        <p class="mt-1 text-xs text-gray-500">Separate tags with commas.</p>
        <x-input-error :messages="$errors->get('tags')" class="mt-2" />
    </div>

    <div>
        <x-input-label value="Content" />

        <div class="mt-1 overflow-hidden rounded-lg border border-gray-300">
            <div
                data-quill
                data-input="content"
                data-placeholder="Write your post content..."
            ></div>
        </div>

        <input type="hidden" id="content" name="content" value="{{ old('content', $post->content ?? '') }}">
        <x-input-error :messages="$errors->get('content')" class="mt-2" />
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status"
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="draft" @selected(old('status', $editing ? $post->status->value : 'draft') === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $editing ? $post->status->value : 'draft') === 'published')>Published</option>
            </select>
            <p class="mt-1 text-xs text-gray-500">Published posts with a future date stay hidden until that date.</p>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="published_at" value="Publish date (optional)" />
            <input id="published_at" name="published_at" type="datetime-local"
                   value="{{ old('published_at', $editing && $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                   class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <p class="mt-1 text-xs text-gray-500">Leave empty to publish immediately.</p>
            <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
        </div>
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>
            {{ $editing ? 'Update post' : 'Create post' }}
        </x-primary-button>

        <a href="{{ route('admin.blog.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
            Cancel
        </a>
    </div>
</form>

@push('scripts')
    @vite('resources/js/post-editor.js')
@endpush

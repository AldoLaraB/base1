<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Actions\Blog\CreatePost;
use App\Actions\Blog\DeletePost;
use App\Actions\Blog\UpdatePost;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Post::class);

        $posts = Post::with(['user', 'tags'])
            ->withCount('comments')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        $this->authorize('create', Post::class);

        return view('admin.blog.create');
    }

    public function store(StorePostRequest $request, CreatePost $createPost)
    {
        $this->authorize('create', Post::class);

        $createPost->execute($request->validated(), $request->user());

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        $post->load('tags');

        return view('admin.blog.edit', [
            'post' => $post,
            'tagsString' => $post->tags->pluck('name')->implode(', '),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post, UpdatePost $updatePost)
    {
        $this->authorize('update', $post);

        $updatePost->execute($post, $request->validated());

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post, DeletePost $deletePost)
    {
        $this->authorize('delete', $post);

        $deletePost->execute($post);

        return redirect()
            ->route('admin.blog.index')
            ->with('success', 'Post deleted successfully.');
    }
}

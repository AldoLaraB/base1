<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PublicPostController extends Controller
{
    public function index()
    {
        $posts = Post::published()
            ->with(['user', 'tags'])
            ->withCount([
                'comments as comments_count' => fn ($query) => $query->where('is_approved', true),
            ])
            ->orderByDesc('published_at')
            ->paginate(config('blog.per_page', 12));

        return view('blog.index', [
            'posts' => $posts,
            'publishedTagIds' => Tag::publishedIds(),
        ]);
    }

    public function byTag(Tag $tag)
    {
        $posts = $tag->posts()
            ->published()
            ->with(['user', 'tags'])
            ->withCount([
                'comments as comments_count' => fn ($query) => $query->where('is_approved', true),
            ])
            ->orderByDesc('published_at')
            ->paginate(config('blog.per_page', 12));

        abort_if($posts->total() === 0, 404);

        return view('blog.tag', [
            'tag' => $tag,
            'posts' => $posts,
            'publishedTagIds' => Tag::publishedIds(),
        ]);
    }

    public function show(Request $request, Post $post)
    {
        $post->load([
            'user',
            'tags',
            'approvedComments.user',
        ]);

        abort_unless($post->isVisibleTo($request->user()), 404);

        if ($post->isPublic()) {
            $post->increment('views');
        }

        return view('blog.show', [
            'post' => $post,
            'publishedTagIds' => Tag::publishedIds(),
        ]);
    }
}

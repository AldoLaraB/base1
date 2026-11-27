<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post)
    {
        $this->authorize('create', Comment::class);

        abort_unless($post->isVisibleTo($request->user()), 404);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->validated('content'),
            'is_approved' => true,
        ]);

        return redirect()
            ->to(route('blog.show', $post->slug).'#comments')
            ->with('success', 'Comment posted successfully.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $postSlug = $comment->post?->slug;

        $comment->delete();

        return $postSlug
            ? redirect()->to(route('blog.show', $postSlug).'#comments')->with('success', 'Comment deleted successfully.')
            : redirect()->route('blog.index')->with('success', 'Comment deleted successfully.');
    }
}

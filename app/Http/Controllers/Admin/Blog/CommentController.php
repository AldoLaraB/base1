<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        $this->authorize('viewAny', Post::class);

        $comments = $post->comments()
            ->with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.blog.comments', compact('post', 'comments'));
    }

    public function toggle(Comment $comment)
    {
        $this->authorize('moderate', $comment);

        $comment->update(['is_approved' => ! $comment->is_approved]);

        return back()->with('success', 'Comment visibility updated.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}

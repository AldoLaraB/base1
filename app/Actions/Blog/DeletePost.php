<?php

namespace App\Actions\Blog;

use App\Models\Post;

class DeletePost
{
    public function execute(Post $post): void
    {
        foreach ($post->media()->get() as $media) {
            $post->deleteMedia($media);
        }

        $post->delete();
    }
}

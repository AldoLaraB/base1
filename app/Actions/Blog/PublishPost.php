<?php

namespace App\Actions\Blog;

use App\Jobs\Blog\SendNewPostNotification;
use App\Models\Post;

class PublishPost
{
    /**
     * Mark a public post as notified and dispatch the newsletter job once.
     */
    public function execute(Post $post): void
    {
        if (! $post->isPublic() || $post->notified_at !== null) {
            return;
        }

        $post->forceFill(['notified_at' => now()])->save();

        SendNewPostNotification::dispatch($post);
    }
}

<?php

namespace App\Actions\Blog;

use App\Models\Post;
use App\Models\Tag;

class SyncPostTags
{
    public function execute(Post $post, ?string $tags): void
    {
        $tagIds = Tag::createFromString($tags);

        $post->tags()->sync($tagIds);
    }
}

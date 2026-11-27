<?php

namespace App\Console\Commands\Blog;

use App\Actions\Blog\PublishPost;
use App\Models\Post;
use Illuminate\Console\Command;

class NotifyScheduledPosts extends Command
{
    protected $signature = 'blog:notify-scheduled';

    protected $description = 'Notify newsletter subscribers about posts whose scheduled publication time has arrived.';

    public function handle(PublishPost $publishPost): int
    {
        $count = 0;

        Post::published()
            ->whereNull('notified_at')
            ->orderBy('id')
            ->each(function (Post $post) use ($publishPost, &$count): void {
                $publishPost->execute($post);
                $count++;
            });

        $this->info(sprintf('Processed %d scheduled post(s).', $count));

        return self::SUCCESS;
    }
}

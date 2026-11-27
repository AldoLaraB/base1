<?php

namespace App\Jobs\Blog;

use App\Mail\Blog\NewPostMail;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendNewPostNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Post $post) {}

    public function handle(): void
    {
        $post = $this->post->refresh();

        if (! $post->isPublic()) {
            return;
        }

        NewsletterSubscriber::active()
            ->orderBy('id')
            ->chunkById(100, function ($subscribers) use ($post): void {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->queue(new NewPostMail($post, $subscriber));
                }
            });
    }
}

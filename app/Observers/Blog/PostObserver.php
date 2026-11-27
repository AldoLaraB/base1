<?php

namespace App\Observers\Blog;

use App\Models\Post;
use App\Services\Blog\BlogSitemapService;
use Illuminate\Support\Facades\Log;
use Throwable;

class PostObserver
{
    public function __construct(private readonly BlogSitemapService $sitemap) {}

    public function saved(Post $post): void
    {
        $this->writeSitemap();
    }

    public function deleted(Post $post): void
    {
        $this->writeSitemap();
    }

    private function writeSitemap(): void
    {
        try {
            $this->sitemap->write();
        } catch (Throwable $exception) {
            Log::warning('Unable to regenerate the blog sitemap.', [
                'exception' => $exception->getMessage(),
            ]);
        }
    }
}

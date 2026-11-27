<?php

namespace App\Console\Commands\Blog;

use App\Services\Blog\BlogSitemapService;
use Illuminate\Console\Command;

class GenerateBlogSitemap extends Command
{
    protected $signature = 'blog:sitemap';

    protected $description = 'Generate the public blog sitemap (public/blog-sitemap.xml).';

    public function handle(BlogSitemapService $sitemap): int
    {
        $count = $sitemap->write();

        $this->info(sprintf(
            'Blog sitemap generated: %d URL(s) written to public/%s',
            $count,
            BlogSitemapService::FILENAME
        ));

        return self::SUCCESS;
    }
}

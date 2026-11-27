<?php

namespace App\Services\Blog;

use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class BlogSitemapService
{
    public const FILENAME = 'blog-sitemap.xml';

    /**
     * Build the blog sitemap XML.
     */
    public function build(): string
    {
        $posts = Post::published()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $baseUrl = rtrim((string) config('app.url'), '/');

        $indexLastmod = $posts->max('updated_at')
            ?? $posts->max('published_at')
            ?? now();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.PHP_EOL;

        $xml .= $this->url($baseUrl.'/blog', $indexLastmod);

        foreach ($posts as $post) {
            $xml .= $this->url(
                $baseUrl.'/blog/'.$post->slug,
                $post->updated_at ?? $post->published_at
            );
        }

        $tags = Tag::whereHas('posts', fn ($query) => $query->published())
            ->orderBy('slug')
            ->get(['id', 'slug']);

        foreach ($tags as $tag) {
            $lastmod = $tag->publishedPosts()->max('posts.updated_at');

            $xml .= $this->url(
                $baseUrl.'/blog/tag/'.$tag->slug,
                $lastmod ? Carbon::parse($lastmod) : null
            );
        }

        $xml .= '</urlset>'.PHP_EOL;

        return $xml;
    }

    /**
     * Write the sitemap. Returns the number of URLs written.
     */
    public function write(?string $path = null): int
    {
        $path ??= public_path(self::FILENAME);

        $directory = dirname($path);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $xml = $this->build();

        file_put_contents($path, $xml, LOCK_EX);

        return substr_count($xml, '<loc>');
    }

    private function url(string $loc, ?CarbonInterface $lastmod): string
    {
        $line = '    <url>'.PHP_EOL;
        $line .= '        <loc>'.htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>'.PHP_EOL;

        if ($lastmod !== null) {
            $line .= '        <lastmod>'.$lastmod->toAtomString().'</lastmod>'.PHP_EOL;
        }

        $line .= '    </url>'.PHP_EOL;

        return $line;
    }
}

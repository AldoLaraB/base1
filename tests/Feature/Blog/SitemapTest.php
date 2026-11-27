<?php

use App\Models\Post;
use App\Models\Tag;
use App\Services\Blog\BlogSitemapService;

afterEach(function () {
    $path = public_path(BlogSitemapService::FILENAME);

    if (is_file($path)) {
        unlink($path);
    }

    $temp = storage_path('app/testing/blog-sitemap.xml');

    if (is_file($temp)) {
        unlink($temp);
    }
});

test('the blog sitemap contains published posts and published tags', function () {
    $tag = Tag::factory()->create();
    $published = Post::factory()->published()->create();
    $draft = Post::factory()->create();

    $published->tags()->attach($tag);

    $xml = app(BlogSitemapService::class)->build();

    expect($xml)
        ->toContain('<loc>'.config('app.url').'/blog</loc>')
        ->toContain('<loc>'.config('app.url').'/blog/'.$published->slug.'</loc>')
        ->toContain('<loc>'.config('app.url').'/blog/tag/'.$tag->slug.'</loc>')
        ->not->toContain($draft->slug);
});

test('the sitemap can be written to a custom path', function () {
    Post::factory()->published()->create();

    $path = storage_path('app/testing/blog-sitemap.xml');
    $count = app(BlogSitemapService::class)->write($path);

    expect(is_file($path))->toBeTrue()
        ->and($count)->toBeGreaterThan(0)
        ->and(file_get_contents($path))->toContain('<urlset');
});

test('the blog sitemap command generates the public file', function () {
    Post::factory()->published()->create();

    $this->artisan('blog:sitemap')->assertSuccessful();

    expect(is_file(public_path(BlogSitemapService::FILENAME)))->toBeTrue();
});

test('saving and deleting a post refreshes the sitemap', function () {
    $post = Post::factory()->published()->create();

    $path = public_path(BlogSitemapService::FILENAME);

    expect(is_file($path))->toBeTrue()
        ->and(file_get_contents($path))->toContain($post->slug);

    $post->delete();

    expect(is_file($path))->toBeTrue();
});

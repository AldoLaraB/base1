<?php

use App\Models\Post;
use App\Models\Tag;

test('the blog index has canonical, social and single h1 tags', function () {
    $response = $this->get(route('blog.index'));

    $response->assertOk();
    $response->assertSee('<link rel="canonical" href="'.route('blog.index').'"', false);
    $response->assertSee('<meta name="robots" content="index,follow">', false);
    $response->assertSee('<meta name="twitter:card"', false);
    $response->assertSee('<meta property="og:site_name"', false);
    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});

test('a blog post has article meta, blog posting json-ld and breadcrumbs', function () {
    $post = Post::factory()->published()->create();

    $response = $this->get(route('blog.show', $post->slug));

    $response->assertOk();
    $response->assertSee('<link rel="canonical" href="'.route('blog.show', $post->slug).'"', false);
    $response->assertSee('<meta property="article:published_time"', false);
    $response->assertSee('<meta property="article:modified_time"', false);
    $response->assertSee('<meta property="article:section" content="Blog">', false);
    $response->assertSee('"@type":"BlogPosting"', false);
    $response->assertSee('"@type":"BreadcrumbList"', false);
    expect(substr_count($response->getContent(), '<h1'))->toBe(1);
});

test('blog pagination has a self-referencing canonical', function () {
    Post::factory()->count(13)->published()->create();

    $this->get(route('blog.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('blog.index').'?page=2"', false);
});

test('a tag page has a canonical and breadcrumb json-ld', function () {
    $tag = Tag::factory()->create();
    $post = Post::factory()->published()->create();
    $post->tags()->attach($tag);

    $this->get(route('blog.tag', $tag->slug))
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('blog.tag', $tag->slug).'"', false)
        ->assertSee('"@type":"BreadcrumbList"', false);
});

<?php

use App\Models\Post;
use App\Models\Tag;

test('the welcome page links to the public blog', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(route('blog.index'), false);
});

test('guests can view a published post', function () {
    $post = Post::factory()->published()->create();

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee($post->title);
});

test('guests cannot view draft posts', function () {
    $post = Post::factory()->create();

    $this->get(route('blog.show', $post->slug))->assertNotFound();
});

test('guests cannot view scheduled posts', function () {
    $post = Post::factory()->scheduled()->create();

    $this->get(route('blog.show', $post->slug))->assertNotFound();
});

test('admins can preview draft posts', function () {
    $post = Post::factory()->create();

    $this->actingAs(adminUser())
        ->get(route('blog.show', $post->slug))
        ->assertOk();
});

test('the blog index only lists published posts', function () {
    $published = Post::factory()->published()->create();
    $draft = Post::factory()->create();

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);
});

test('a tag page lists only published posts with that tag', function () {
    $tag = Tag::factory()->create(['name' => 'Alpha', 'slug' => 'alpha']);

    $published = Post::factory()->published()->create();
    $draft = Post::factory()->create();

    $published->tags()->attach($tag);
    $draft->tags()->attach($tag);

    $this->get(route('blog.tag', $tag->slug))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);
});

test('an unknown tag returns a 404', function () {
    $this->get(route('blog.tag', 'unknown-tag'))->assertNotFound();
});

test('a tag without published posts returns a 404', function () {
    $tag = Tag::factory()->create();
    $draft = Post::factory()->create();
    $draft->tags()->attach($tag);

    $this->get(route('blog.tag', $tag->slug))->assertNotFound();
});

test('viewing a published post increments its views', function () {
    $post = Post::factory()->published()->create();

    $this->get(route('blog.show', $post->slug))->assertOk();
    $this->get(route('blog.show', $post->slug))->assertOk();

    expect($post->fresh()->views)->toBe(2);
});

test('script tags in post content are sanitized', function () {
    $payload = '<script>alert(1)</script>';
    $post = Post::factory()->published()->create(['content' => $payload]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertDontSee($payload, false);
});

test('rich text html is sanitized but keeps formatting', function () {
    $post = Post::factory()->published()->create([
        'content' => '<p>Hello <strong>world</strong></p><script>alert(1)</script>',
    ]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee('<strong>world</strong>', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('plain text content is rendered as markdown paragraphs', function () {
    $post = Post::factory()->published()->create([
        'content' => "First line.\n\nSecond line.",
    ]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee('<p>First line.</p>', false)
        ->assertSee('<p>Second line.</p>', false);
});

test('youtube embeds are rendered and foreign iframes are stripped', function () {
    $post = Post::factory()->published()->create([
        'content' => '<p>Video:</p>'
            .'<iframe class="ql-video" src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen="true"></iframe>'
            .'<iframe src="https://evil.example.com/x"></iframe>',
    ]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
        ->assertDontSee('evil.example.com', false);
});

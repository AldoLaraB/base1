<?php

use App\Jobs\Blog\SendNewPostNotification;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

test('guests are redirected from the admin blog', function () {
    $this->get(route('admin.blog.index'))->assertRedirect(route('login'));
});

test('non-admin users cannot access the admin blog', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.blog.index'))->assertForbidden();
    $this->actingAs($user)->get(route('admin.blog.create'))->assertForbidden();
    $this->actingAs($user)->post(route('admin.blog.store'), [])->assertForbidden();
});

test('editors are not allowed to manage blog posts', function () {
    $role = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);
    $editor = User::factory()->create();
    $editor->assignRole($role);

    $this->actingAs($editor)->get(route('admin.blog.index'))->assertForbidden();
});

test('admins can open the create and edit screens', function () {
    $admin = adminUser();
    $post = Post::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)->get(route('admin.blog.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.blog.edit', $post))->assertOk();
});

test('admins can create a post with a cover image and tags', function () {
    Storage::fake('public');

    $admin = adminUser();

    $response = $this->actingAs($admin)->post(route('admin.blog.store'), [
        'title' => 'First post',
        'content' => '<p>Hello <strong>world</strong></p>',
        'status' => 'draft',
        'tags' => 'news, market',
        'cover_image' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
    ]);

    $response->assertRedirect(route('admin.blog.index'));

    $post = Post::firstOrFail();
    $media = $post->primaryMedia('cover');

    expect($post->title)->toBe('First post')
        ->and($post->slug)->toBe('first-post')
        ->and($post->tags)->toHaveCount(2)
        ->and($media)->not->toBeNull()
        ->and($media->path)->toEndWith('.webp');

    Storage::disk('public')->assertExists($media->path);
});

test('publishing a post dispatches the newsletter exactly once', function () {
    Queue::fake();

    $admin = adminUser();

    $this->actingAs($admin)->post(route('admin.blog.store'), [
        'title' => 'Published post',
        'content' => '<p>Hello</p>',
        'status' => 'published',
    ])->assertRedirect();

    $post = Post::firstOrFail();

    expect($post->notified_at)->not->toBeNull();
    Queue::assertPushed(SendNewPostNotification::class, 1);

    $this->actingAs($admin)->put(route('admin.blog.update', $post), [
        'title' => 'Published post updated',
        'content' => '<p>Hello again</p>',
        'status' => 'published',
    ])->assertRedirect();

    Queue::assertPushed(SendNewPostNotification::class, 1);
});

test('drafts do not dispatch the newsletter', function () {
    Queue::fake();

    $this->actingAs(adminUser())->post(route('admin.blog.store'), [
        'title' => 'Draft post',
        'content' => '<p>Hello</p>',
        'status' => 'draft',
    ])->assertRedirect();

    Queue::assertNotPushed(SendNewPostNotification::class);
});

test('admins can update a post without changing its slug', function () {
    $post = Post::factory()->create(['title' => 'Old title']);

    $this->actingAs(adminUser())->put(route('admin.blog.update', $post), [
        'title' => 'New title',
        'content' => '<p>Updated content</p>',
        'status' => 'draft',
        'tags' => 'updated',
    ])->assertRedirect(route('admin.blog.index'));

    $post->refresh();

    expect($post->title)->toBe('New title')
        ->and($post->slug)->not->toBe('new-title')
        ->and($post->tags->pluck('name')->all())->toBe(['updated']);
});

test('replacing a cover removes the previous file', function () {
    Storage::fake('public');

    $post = Post::factory()->create();
    $post->addMedia(UploadedFile::fake()->image('old.jpg', 800, 600), 'cover', true);
    $old = $post->primaryMedia('cover');

    $this->actingAs(adminUser())->put(route('admin.blog.update', $post), [
        'title' => $post->title,
        'content' => $post->content,
        'status' => 'draft',
        'cover_image' => UploadedFile::fake()->image('new.jpg', 800, 600),
    ])->assertRedirect();

    $new = $post->fresh()->primaryMedia('cover');

    expect($new->id)->not->toBe($old->id);
    Storage::disk('public')->assertMissing($old->path);
    Storage::disk('public')->assertExists($new->path);
});

test('deleting a post removes its cover file', function () {
    Storage::fake('public');

    $post = Post::factory()->create();
    $post->addMedia(UploadedFile::fake()->image('cover.jpg', 800, 600), 'cover', true);
    $media = $post->primaryMedia('cover');
    $path = $media->path;

    $this->actingAs(adminUser())
        ->delete(route('admin.blog.destroy', $post))
        ->assertRedirect(route('admin.blog.index'));

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    $this->assertDatabaseMissing('media', ['id' => $media->id]);
    Storage::disk('public')->assertMissing($path);
});

test('post validation is enforced', function () {
    $this->actingAs(adminUser())
        ->post(route('admin.blog.store'), [])
        ->assertSessionHasErrors(['title', 'content', 'status']);
});

test('admins can view the comments moderation screen', function () {
    $post = Post::factory()->create();

    $this->actingAs(adminUser())
        ->get(route('admin.blog.comments.index', $post))
        ->assertOk();
});

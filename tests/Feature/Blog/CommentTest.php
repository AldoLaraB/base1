<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

test('guests cannot comment', function () {
    $post = Post::factory()->published()->create();

    $this->post(route('blog.comments.store', $post->slug), [
        'content' => 'A comment',
    ])->assertRedirect(route('login'));
});

test('authenticated users can comment on published posts', function () {
    $post = Post::factory()->published()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('blog.comments.store', $post->slug), [
            'content' => 'Nice post',
        ])
        ->assertRedirect(route('blog.show', $post->slug).'#comments');

    $this->assertDatabaseHas('comments', [
        'post_id' => $post->id,
        'user_id' => $user->id,
        'content' => 'Nice post',
        'is_approved' => true,
    ]);
});

test('users cannot comment on drafts they cannot see', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('blog.comments.store', $post->slug), [
            'content' => 'A comment',
        ])
        ->assertNotFound();

    $this->assertDatabaseCount('comments', 0);
});

test('unapproved comments are hidden from the public post', function () {
    $post = Post::factory()->published()->create();
    Comment::factory()->unapproved()->create([
        'post_id' => $post->id,
        'content' => 'Hidden comment',
    ]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertDontSee('Hidden comment');
});

test('a comment author can delete their own comment', function () {
    $user = User::factory()->create();
    $comment = Comment::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->delete(route('blog.comments.destroy', $comment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
});

test('an admin can delete any comment', function () {
    $comment = Comment::factory()->create();

    $this->actingAs(adminUser())
        ->delete(route('blog.comments.destroy', $comment))
        ->assertRedirect();

    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
});

test('other users cannot delete a comment', function () {
    $comment = Comment::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('blog.comments.destroy', $comment))
        ->assertForbidden();

    $this->assertDatabaseHas('comments', ['id' => $comment->id]);
});

test('admins can hide and approve comments', function () {
    $comment = Comment::factory()->create(['is_approved' => true]);

    $this->actingAs(adminUser())
        ->patch(route('admin.blog.comments.toggle', $comment))
        ->assertRedirect();

    expect($comment->fresh()->is_approved)->toBeFalse();
});

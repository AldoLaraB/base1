<?php

use App\Jobs\Blog\SendNewPostNotification;
use App\Mail\Blog\NewPostMail;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

afterEach(function () {
    Carbon::setTestNow();
});

test('visitors can subscribe to the newsletter', function () {
    $this->post(route('newsletter.subscribe'), [
        'email' => 'reader@example.com',
    ])->assertRedirect()->assertSessionHas('newsletter_status');

    $subscriber = NewsletterSubscriber::firstOrFail();

    expect($subscriber->email)->toBe('reader@example.com')
        ->and($subscriber->token)->toHaveLength(64)
        ->and($subscriber->isActive())->toBeTrue();
});

test('subscribing twice does not create duplicate records', function () {
    $this->post(route('newsletter.subscribe'), ['email' => 'reader@example.com']);
    $this->post(route('newsletter.subscribe'), ['email' => 'reader@example.com']);

    expect(NewsletterSubscriber::count())->toBe(1);
});

test('a subscriber can unsubscribe using the token', function () {
    $subscriber = NewsletterSubscriber::factory()->create();

    $this->get(route('newsletter.unsubscribe', $subscriber->token))
        ->assertOk()
        ->assertSee('You have been unsubscribed');

    expect($subscriber->fresh()->unsubscribed_at)->not->toBeNull();
});

test('an unknown unsubscribe token returns a 404', function () {
    $this->get(route('newsletter.unsubscribe', 'unknown-token'))->assertNotFound();
});

test('publishing dispatches the newsletter job only once', function () {
    Queue::fake();

    $this->actingAs(adminUser())->post(route('admin.blog.store'), [
        'title' => 'Newsletter post',
        'content' => '<p>Hello</p>',
        'status' => 'published',
    ])->assertRedirect();

    $post = Post::firstOrFail();

    expect($post->notified_at)->not->toBeNull();
    Queue::assertPushed(SendNewPostNotification::class, 1);
});

test('scheduled posts are notified when their publication time arrives', function () {
    Queue::fake();
    Carbon::setTestNow('2026-01-01 10:00:00');

    $this->actingAs(adminUser())->post(route('admin.blog.store'), [
        'title' => 'Scheduled post',
        'content' => '<p>Hello</p>',
        'status' => 'published',
        'published_at' => '2026-01-02 10:00:00',
    ])->assertRedirect();

    Queue::assertNotPushed(SendNewPostNotification::class);

    Carbon::setTestNow('2026-01-02 11:00:00');

    $this->artisan('blog:notify-scheduled')->assertSuccessful();

    Queue::assertPushed(SendNewPostNotification::class, 1);
    expect(Post::firstOrFail()->notified_at)->not->toBeNull();
});

test('the newsletter job queues mail only to active subscribers', function () {
    Mail::fake();

    $post = Post::factory()->published()->create();
    $active = NewsletterSubscriber::factory()->create();
    NewsletterSubscriber::factory()->unsubscribed()->create();

    (new SendNewPostNotification($post))->handle();

    Mail::assertQueued(NewPostMail::class, 1);
    Mail::assertQueued(NewPostMail::class, fn (NewPostMail $mail) => $mail->hasTo($active->email));
});

test('the newsletter email contains an unsubscribe link', function () {
    $post = Post::factory()->published()->create();
    $subscriber = NewsletterSubscriber::factory()->create();

    $html = (new NewPostMail($post, $subscriber))->render();

    expect($html)->toContain($subscriber->unsubscribeUrl());
});

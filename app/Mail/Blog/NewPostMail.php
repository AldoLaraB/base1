<?php

namespace App\Mail\Blog;

use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewPostMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Post $post,
        public NewsletterSubscriber $subscriber,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New post: '.$this->post->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.blog.new-post',
            with: [
                'post' => $this->post,
                'subscriber' => $this->subscriber,
                'url' => route('blog.show', $this->post->slug),
                'unsubscribeUrl' => $this->subscriber->unsubscribeUrl(),
            ],
        );
    }
}

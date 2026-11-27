<?php

namespace App\Actions\Blog;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Str;

class SubscribeToNewsletter
{
    public function execute(string $email): NewsletterSubscriber
    {
        $email = Str::lower(trim($email));

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);

        if (! $subscriber->exists) {
            $subscriber->token = Str::random(64);
            $subscriber->subscribed_at = now();
        } elseif ($subscriber->unsubscribed_at !== null) {
            $subscriber->token = Str::random(64);
            $subscriber->subscribed_at = now();
            $subscriber->unsubscribed_at = null;
        }

        $subscriber->save();

        return $subscriber;
    }
}

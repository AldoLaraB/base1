<?php

namespace App\Actions\Blog;

use App\Models\NewsletterSubscriber;

class UnsubscribeFromNewsletter
{
    public function execute(string $token): ?NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->first();

        if (! $subscriber) {
            return null;
        }

        if ($subscriber->unsubscribed_at === null) {
            $subscriber->update(['unsubscribed_at' => now()]);
        }

        return $subscriber;
    }
}

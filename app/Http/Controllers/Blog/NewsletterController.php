<?php

namespace App\Http\Controllers\Blog;

use App\Actions\Blog\SubscribeToNewsletter;
use App\Actions\Blog\UnsubscribeFromNewsletter;
use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeNewsletterRequest;

class NewsletterController extends Controller
{
    public function subscribe(SubscribeNewsletterRequest $request, SubscribeToNewsletter $subscribe)
    {
        if ($request->filled('website')) {
            return back()->with('newsletter_status', 'Thanks for subscribing.');
        }

        $subscribe->execute($request->validated('email'));

        return back()->with('newsletter_status', 'Thanks for subscribing. Check your inbox for the next post.');
    }

    public function unsubscribe(string $token, UnsubscribeFromNewsletter $unsubscribe)
    {
        $subscriber = $unsubscribe->execute($token);

        abort_if($subscriber === null, 404);

        return view('blog.newsletter-unsubscribed', compact('subscriber'));
    }
}

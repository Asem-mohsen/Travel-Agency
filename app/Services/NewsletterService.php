<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;

class NewsletterService
{
    /** Idempotent: subscribing twice is fine, and a past unsubscribe is undone. */
    public function subscribe(string $email, string $locale): NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => mb_strtolower(trim($email))]);
        $subscriber->fill(['locale' => $locale, 'unsubscribed_at' => null]);
        $subscriber->confirmed_at ??= now();
        $subscriber->save();

        return $subscriber;
    }
}

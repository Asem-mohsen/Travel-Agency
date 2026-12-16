<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\SubscribeNewsletterRequest;
use App\Services\NewsletterService;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(SubscribeNewsletterRequest $request, NewsletterService $newsletter): RedirectResponse
    {
        $newsletter->subscribe($request->validated('email'), app()->getLocale());

        // Same answer whether or not the address was already on the list, so the form can't be used to check emails.
        return back()->with('newsletter', __('site.newsletter.thanks'));
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

/** "Get a website like this" requests from visitors of the demo, emailed to Pyraven. */
class WebsiteRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('websiteRequest', [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:3000'],
        ], [], __('site.attributes'));

        $body = "New website request from {$request->getHost()}\n\n"
            ."Name: {$data['name']}\n"
            ."Email: {$data['email']}\n"
            .'Phone: '.($data['phone'] ?? '-')."\n"
            .'Language: '.app()->getLocale()."\n"
            .'Page: '.url()->previous()."\n\n"
            .($data['message'] ?? '(no message)');

        try {
            Mail::raw($body, function (Message $mail) use ($data) {
                $mail->to(config('pharos.demo_cta.email'))
                    ->replyTo($data['email'], $data['name'])
                    ->subject('Website request: '.$data['name']);
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['form' => __('site.demo_cta.failed')], 'websiteRequest');
        }

        return back()->with('website_request', true);
    }
}

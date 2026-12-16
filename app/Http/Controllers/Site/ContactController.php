<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreContactInquiryRequest;
use App\Models\ContactInquiry;
use App\Services\ContactInquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact', ['topics' => ContactInquiry::TOPICS, 'active' => 'contact']);
    }

    public function store(StoreContactInquiryRequest $request, ContactInquiryService $inquiries): RedirectResponse
    {
        $inquiry = $inquiries->submit($request->safe()->except('privacy'), app()->getLocale(), $request->ip());

        return redirect()->to(lroute('contact').'#form')->with('contact', ['reference' => $inquiry->reference]);
    }
}

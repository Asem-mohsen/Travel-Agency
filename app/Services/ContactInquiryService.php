<?php

namespace App\Services;

use App\Enums\InquiryStatus;
use App\Events\SubmissionReceived;
use App\Models\ContactInquiry;

class ContactInquiryService
{
    public function __construct(private ReferenceGenerator $references) {}

    public function submit(array $data, string $locale, ?string $ip): ContactInquiry
    {
        $inquiry = ContactInquiry::create([
            ...$data,
            'reference' => $this->references->inquiry(),
            'status' => InquiryStatus::New,
            'locale' => $locale,
            'ip_address' => $ip,
        ]);

        SubmissionReceived::dispatch($inquiry);

        return $inquiry;
    }
}

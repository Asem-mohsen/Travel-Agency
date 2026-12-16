<?php

namespace App\Events;

use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\TripRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** A customer sent a booking request, a trip request or a contact message from the website. */
class SubmissionReceived
{
    use Dispatchable, SerializesModels;

    public function __construct(public Booking|TripRequest|ContactInquiry $submission) {}
}

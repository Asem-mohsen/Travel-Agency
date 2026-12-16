<?php

return [
    'ack' => [
        'subject' => [
            'booking' => 'We received your booking request (:reference)',
            'trip_request' => 'We received your trip request (:reference)',
            'inquiry' => 'We received your message (:reference)',
        ],
        'greeting' => 'Hello :name,',
        'body' => [
            'booking' => 'Thank you for your booking request. A travel designer is checking availability and will contact you within 24 hours to confirm the details.',
            'trip_request' => 'Thank you for telling us about your trip. A travel designer will send you a first itinerary and price within 24 hours.',
            'inquiry' => 'Thank you for your message. We will reply within one working day.',
        ],
        'reference' => 'Your reference: :reference',
        'no_payment' => 'You have not been charged. We never ask for card details by email; payment is only arranged after we confirm your trip.',
        'whatsapp' => 'Message us on WhatsApp',
        'signoff' => 'Warm regards, the :brand team',
    ],
];

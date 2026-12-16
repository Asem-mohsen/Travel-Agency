@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'TouristTrip',
        'name' => $trip->title,
        'description' => $trip->summary,
        'url' => lroute('trips.show', $trip),
        'touristType' => $trip->categories->pluck('name')->values()->all(),
        'itinerary' => [
            '@type' => 'ItemList',
            'numberOfItems' => $trip->itineraryDays->count(),
            'itemListElement' => $trip->itineraryDays->map(fn ($d) => ['@type' => 'ListItem', 'position' => $d->day_number, 'name' => $d->title])->values()->all(),
        ],
        'offers' => [
            '@type' => 'Offer',
            'price' => number_format($trip->effectivePrice(), 2, '.', ''),
            'priceCurrency' => $trip->currency,
            'availability' => 'https://schema.org/InStock',
            'url' => lroute('trips.show', $trip),
        ],
        'provider' => ['@type' => 'TravelAgency', 'name' => $site->name(), 'url' => url('/')],
    ];
    if ($image = $trip->imageUrl('cover', 'large')) {
        $schema['image'] = $image;
    }
    // Ratings only when real approved reviews exist.
    if ($trip->reviews_count > 0) {
        $schema['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => (string) $trip->rating_avg, 'reviewCount' => $trip->reviews_count, 'bestRating' => 5];
        $schema['review'] = $reviews->take(3)->map(fn ($r) => [
            '@type' => 'Review',
            'author' => ['@type' => 'Person', 'name' => $r->customer_name],
            'reviewRating' => ['@type' => 'Rating', 'ratingValue' => $r->rating, 'bestRating' => 5],
            'reviewBody' => $r->body,
        ])->values()->all();
    }
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

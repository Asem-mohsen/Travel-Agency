<?php

use App\Enums\ReviewStatus;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\NewsletterSubscriber;
use App\Models\Review;
use App\Models\Trip;
use App\Models\TripRequest;
use App\Services\ReviewService;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    seedSite();
    Notification::fake();
});

describe('plan your trip', function () {
    function planData(array $overrides = []): array
    {
        return array_merge(honeypot(), [
            'destinations' => Destination::whereIn('slug', ['luxor', 'aswan'])->pluck('id')->all(),
            'experiences' => ['temples', 'nile_cruise'],
            'arrival_date' => now()->addMonths(2)->toDateString(),
            'departure_date' => now()->addMonths(2)->addDays(9)->toDateString(),
            'adults' => 2,
            'children' => 0,
            'budget_range' => '125000_250000',
            'accommodation' => 'luxury',
            'name' => 'James Reid',
            'email' => 'james@example.com',
            'phone' => '+44 7700 900123',
            'requirements' => 'Our first visit to Egypt.',
            'privacy' => '1',
        ], $overrides);
    }

    it('stores a trip request with its destinations', function () {
        $this->post('/plan-your-trip', planData())->assertRedirect('/plan-your-trip#plan')->assertSessionHas('plan.reference');

        $request = TripRequest::sole();
        expect($request->reference)->toStartWith('PH-T-')
            ->and($request->destinations->pluck('slug')->sort()->values()->all())->toBe(['aswan', 'luxor'])
            ->and($request->experiences)->toBe(['Temples & tombs', 'Nile cruise']);
    });

    it('accepts a free-text destination instead of a ticked one', function () {
        $this->post('/plan-your-trip', planData(['destinations' => [], 'other_destinations' => 'Dahab and Fayoum']))->assertSessionHasNoErrors();
    });

    it('validates the trip request', function (array $data, string $field) {
        $this->from('/plan-your-trip')->post('/plan-your-trip', planData($data))->assertRedirect('/plan-your-trip#plan')->assertSessionHasErrors($field);
        expect(TripRequest::count())->toBe(0);
    })->with([
        'no destination' => [['destinations' => [], 'other_destinations' => ''], 'destinations'],
        'unknown destination' => [['destinations' => [99999]], 'destinations.0'],
        'leaves before arriving' => [['departure_date' => now()->addMonth()->toDateString()], 'departure_date'],
        'arrival in the past' => [['arrival_date' => now()->subDay()->toDateString()], 'arrival_date'],
        'unknown budget' => [['budget_range' => 'millions'], 'budget_range'],
        'unknown experience' => [['experiences' => ['skydiving']], 'experiences.0'],
    ]);
});

describe('contact', function () {
    it('stores an inquiry', function () {
        $this->post('/ar/contact', honeypot() + [
            'name' => 'منى حسن', 'email' => 'mona@example.com', 'topic' => 'group',
            'message' => 'نريد تنظيم رحلة لمجموعة من عشرين شخصًا في أبريل.', 'privacy' => '1',
        ])->assertRedirect('/ar/contact#form');

        expect(ContactInquiry::sole())->topic->toBe('group')->locale->toBe('ar')->reference->toStartWith('PH-C-');
    });

    it('requires a real message', function () {
        $this->post('/contact', honeypot() + ['name' => 'A B', 'email' => 'a@example.com', 'message' => 'hi', 'privacy' => '1'])
            ->assertSessionHasErrors('message');
    });
});

describe('reviews', function () {
    function reviewData(array $overrides = []): array
    {
        return array_merge(honeypot(), [
            'customer_name' => 'Priya Raman', 'email' => 'priya@example.com', 'country' => 'United Kingdom',
            'rating' => 5, 'trip_id' => Trip::where('slug', 'classic-egypt-cairo-luxor-aswan')->value('id'),
            'body' => 'Every transfer was on time and the felucca evening in Aswan was unforgettable.',
            'travelled_on' => now()->subMonth()->format('Y-m'), 'privacy' => '1',
        ], $overrides);
    }

    it('keeps new reviews hidden until staff approve them', function () {
        $this->post('/reviews', reviewData())->assertRedirect('/reviews#write')->assertSessionHas('review');

        $review = Review::sole();
        expect($review->status)->toBe(ReviewStatus::Pending);
        $this->get('/reviews')->assertDontSee('felucca evening in Aswan');

        app(ReviewService::class)->approve($review);
        $this->get('/reviews')->assertSee('felucca evening in Aswan');
    });

    it('updates the trip rating only from approved reviews', function () {
        $trip = Trip::where('slug', 'classic-egypt-cairo-luxor-aswan')->first();
        $this->post('/reviews', reviewData(['rating' => 4]));
        expect($trip->fresh()->reviews_count)->toBe(0);

        app(ReviewService::class)->approve(Review::sole());
        expect($trip->fresh())->reviews_count->toBe(1)->and((float) $trip->fresh()->rating_avg)->toBe(4.0);
    });

    it('validates reviews', function (array $data, string $field) {
        $this->post('/reviews', reviewData($data))->assertSessionHasErrorsIn('review', $field);
    })->with([
        'rating out of range' => [['rating' => 6], 'rating'],
        'too short' => [['body' => 'Great!'], 'body'],
        'future travel date' => [['travelled_on' => now()->addMonths(2)->format('Y-m')], 'travelled_on'],
        'unknown trip' => [['trip_id' => 99999], 'trip_id'],
    ]);

    it('escapes review text', function () {
        Review::create([
            'customer_name' => 'Test', 'email' => 't@example.com', 'rating' => 5, 'locale' => 'en', 'source' => 'website',
            'status' => ReviewStatus::Approved, 'body' => '<script>alert(1)</script> lovely trip with great guides all week long',
        ]);

        $this->get('/reviews')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    });
});

describe('newsletter', function () {
    it('subscribes once and answers the same way for repeats', function () {
        $this->post('/newsletter', honeypot() + ['email' => 'Reader@Example.com'])->assertSessionHas('newsletter');
        $this->post('/newsletter', honeypot() + ['email' => 'reader@example.com'])->assertSessionHas('newsletter');

        expect(NewsletterSubscriber::count())->toBe(1);
    });

    it('rejects invalid emails into its own error bag', function () {
        $this->post('/newsletter', honeypot() + ['email' => 'nope'])->assertSessionHasErrorsIn('newsletter', 'email');
    });
});

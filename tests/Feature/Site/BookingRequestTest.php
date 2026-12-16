<?php

use App\Enums\BookingStatus;
use App\Enums\DepartureStatus;
use App\Enums\PublishStatus;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Trip;
use App\Notifications\NewSubmissionForStaff;
use App\Notifications\SubmissionAcknowledgement;
use App\Support\Permissions;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    seedSite();
    Notification::fake();
    $this->trip = Trip::where('slug', 'classic-egypt-cairo-luxor-aswan')->first();
});

function bookingData(array $overrides = []): array
{
    return array_merge(honeypot(), [
        'customer_name' => 'Sophie Laurent',
        'email' => 'Sophie@Example.com',
        'phone' => '+33 6 12 34 56 78',
        'country' => 'France',
        'adults' => 2,
        'children' => 1,
        'preferred_date' => now()->addMonth()->toDateString(),
        'notes' => 'Anniversary trip.',
        'privacy' => '1',
    ], $overrides);
}

it('stores a booking request for a trip and confirms it to the visitor', function () {
    $this->post('/trips/'.$this->trip->slug.'/book', bookingData())
        ->assertRedirect('/trips/'.$this->trip->slug.'#book')
        ->assertSessionHas('booking.reference');

    $booking = Booking::sole();
    expect($booking)
        ->status->toBe(BookingStatus::New)
        ->email->toBe('sophie@example.com')
        ->locale->toBe('en')
        ->bookable->is($this->trip)->toBeTrue()
        ->reference->toMatch('/^PH-[A-Z2-9]{5}$/')
        ->and((float) $booking->estimated_total)->toBe(64500.0 * 3);

    $this->followRedirects($this->post('/trips/'.$this->trip->slug.'/book', bookingData()))
        ->assertSee(__('site.booking.done.title'));
});

it('emails the visitor in their language and alerts the sales team', function () {
    $admin = staff(Permissions::ROLE_SUPER_ADMIN);
    $agent = staff(Permissions::ROLE_SALES_AGENT);

    $this->post('/ar/trips/'.$this->trip->slug.'/book', bookingData())->assertRedirect();

    Notification::assertSentOnDemand(SubmissionAcknowledgement::class, function ($notification, $channels, $notifiable) {
        return $notifiable->routes['mail'] === 'sophie@example.com' && $notification->locale === 'ar';
    });
    Notification::assertSentTo($admin, NewSubmissionForStaff::class);
    // Agents only see unassigned and their own work, but are not pinged for every request.
    Notification::assertNotSentTo($agent, NewSubmissionForStaff::class);
    expect(Booking::sole()->locale)->toBe('ar');
});

it('books a fixed departure and uses its price', function () {
    $departure = $this->trip->departures()->first();
    $departure->update(['status' => DepartureStatus::Open, 'price_override' => 1100, 'starts_on' => now()->addMonths(2)]);

    $this->post('/trips/'.$this->trip->slug.'/book', bookingData(['trip_departure_id' => $departure->id, 'preferred_date' => null, 'children' => 0]))
        ->assertSessionHasNoErrors();

    expect(Booking::sole())
        ->trip_departure_id->toBe($departure->id)
        ->and((float) Booking::sole()->estimated_total)->toBe(2200.0);
});

it('refuses a departure that is sold out or belongs to another trip', function () {
    $full = $this->trip->departures()->first();
    $full->update(['status' => DepartureStatus::Full]);
    $otherTrip = Trip::whereKeyNot($this->trip->id)->whereHas('departures')->first()->departures()->first();

    foreach ([$full, $otherTrip] as $departure) {
        $this->post('/trips/'.$this->trip->slug.'/book', bookingData(['trip_departure_id' => $departure->id]))
            ->assertSessionHasErrorsIn('booking', 'trip_departure_id');
    }

    expect(Booking::count())->toBe(0);
});

it('validates the booking form', function (array $data, string $field) {
    $this->from('/trips/'.$this->trip->slug)->post('/trips/'.$this->trip->slug.'/book', bookingData($data))
        ->assertRedirect('/trips/'.$this->trip->slug.'#book')
        ->assertSessionHasErrorsIn('booking', $field);

    expect(Booking::count())->toBe(0);
})->with([
    'missing name' => [['customer_name' => ''], 'customer_name'],
    'bad email' => [['email' => 'not-an-email'], 'email'],
    'phone without country code' => [['phone' => '0100 000 0000'], 'phone'],
    'no adults' => [['adults' => 0], 'adults'],
    'group too big' => [['adults' => 31], 'adults'],
    'date in the past' => [['preferred_date' => now()->subDay()->toDateString()], 'preferred_date'],
    'no date at all' => [['preferred_date' => null], 'preferred_date'],
    'privacy not accepted' => [['privacy' => null], 'privacy'],
    'notes too long' => [['notes' => str_repeat('a', 2001)], 'notes'],
]);

it('shows validation messages in Arabic on Arabic pages', function () {
    $this->followRedirects($this->from('/ar/trips/'.$this->trip->slug)->post('/ar/trips/'.$this->trip->slug.'/book', bookingData(['customer_name' => ''])))
        ->assertSee('مطلوب');
});

it('takes booking requests for activities', function () {
    $activity = Activity::published()->first();

    $this->post('/activities/'.$activity->slug.'/book', bookingData())->assertSessionHasNoErrors();

    expect(Booking::sole()->bookable->is($activity))->toBeTrue();
});

it('does not accept bookings for unpublished trips', function () {
    $this->trip->update(['status' => PublishStatus::Draft]);

    $this->post('/trips/'.$this->trip->slug.'/book', bookingData())->assertNotFound();
    expect(Booking::count())->toBe(0);
});

it('silently drops submissions that fill the honeypot', function () {
    $this->post('/trips/'.$this->trip->slug.'/book', bookingData([config('honeypot.name_field_name') => 'spam bot']))
        ->assertOk();

    expect(Booking::count())->toBe(0);
    Notification::assertNothingSent();
});

it('drops submissions sent faster than a person could type', function () {
    $this->post('/trips/'.$this->trip->slug.'/book', bookingData([config('honeypot.valid_from_field_name') => encrypt(now()->addSeconds(5)->timestamp)]));

    expect(Booking::count())->toBe(0);
});

it('rate limits public forms per visitor', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/trips/'.$this->trip->slug.'/book', bookingData(['email' => "guest{$i}@example.com"]))->assertRedirect();
    }

    $this->post('/trips/'.$this->trip->slug.'/book', bookingData(['email' => 'guest6@example.com']))->assertStatus(429);
    expect(Booking::count())->toBe(5);
});

it('never asks for or stores payment details', function () {
    $html = strtolower($this->get('/trips/'.$this->trip->slug)->getContent());

    expect($html)->not->toContain('card number')->not->toContain('cvv')->not->toContain('credit card')
        ->and(Schema::getColumnListing('bookings'))->not->toContain('card_number');
});

<?php

use App\Enums\PublishStatus;
use App\Models\Activity;
use App\Models\Destination;
use App\Models\Trip;
use App\Support\Permissions;

beforeEach(fn () => seedSite());

it('renders every public page in both languages', function (string $path) {
    $trip = Trip::published()->first();
    $activity = Activity::published()->first();
    $destination = Destination::published()->first();
    $path = strtr($path, ['{trip}' => $trip->slug, '{activity}' => $activity->slug, '{destination}' => $destination->slug]);

    $this->get($path)->assertOk()->assertSee('lang="en" dir="ltr"', false);
    $this->get('/ar'.($path === '/' ? '' : $path))->assertOk()->assertSee('lang="ar" dir="rtl"', false);
})->with([
    'home' => '/',
    'trips' => '/trips',
    'trip' => '/trips/{trip}',
    'activities' => '/activities',
    'activity' => '/activities/{activity}',
    'destination' => '/destinations/{destination}',
    'plan' => '/plan-your-trip',
    'reviews' => '/reviews',
    'about' => '/about',
    'contact' => '/contact',
    'privacy' => '/privacy-policy',
    'terms' => '/terms',
]);

it('shows Arabic content on Arabic pages', function () {
    $trip = Trip::where('slug', 'classic-egypt-cairo-luxor-aswan')->first();

    $this->get('/ar/trips/'.$trip->slug)
        ->assertOk()
        ->assertSee($trip->getTranslation('title', 'ar'))
        ->assertDontSee($trip->getTranslation('title', 'en'));
});

it('links each page to its translation', function () {
    $this->get('/trips?sort=price-asc')
        ->assertSee('hreflang="ar" href="'.url('/ar/trips').'?sort=price-asc"', false)
        ->assertSee('hreflang="en" href="'.url('/trips').'?sort=price-asc"', false);
});

it('hides unpublished trips from visitors but lets staff preview them', function () {
    $trip = Trip::first();
    $trip->update(['status' => PublishStatus::Draft]);

    $this->get('/trips/'.$trip->slug)->assertNotFound();
    $this->get('/trips')->assertDontSee($trip->title);

    $this->actingAs(staff(Permissions::ROLE_CONTENT_EDITOR))
        ->get('/trips/'.$trip->slug)
        ->assertOk()
        ->assertSee(__('site.preview_notice'));
});

it('hides trips scheduled for a later date', function () {
    $trip = Trip::first();
    $trip->update(['published_at' => now()->addWeek()]);

    $this->get('/trips/'.$trip->slug)->assertNotFound();
});

it('returns a branded 404 in the right language', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee(__('site.errors.404.title', [], 'en'));
    $this->get('/ar/no-such-page')->assertNotFound()->assertSee(__('site.errors.404.title', [], 'ar'));
});

it('sends security headers', function () {
    $this->get('/')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Content-Language', 'en');
});

it('never shows a raw translation key', function (string $path) {
    $html = $this->get($path)->assertOk()->getContent();

    expect($html)->not->toMatch('/\b(site|enums|mail)\.[a-z_]+\.[a-z0-9_.\-]+/');
})->with(['/', '/ar', '/trips', '/ar/trips', '/plan-your-trip', '/ar/plan-your-trip', '/reviews', '/ar/contact', '/ar/about']);

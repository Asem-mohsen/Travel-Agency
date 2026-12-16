<?php

use App\Enums\PublishStatus;
use App\Models\Trip;
use App\Settings\SeoSettings;

beforeEach(fn () => seedSite());

it('lists every published page in both languages in the sitemap', function () {
    $draft = Trip::first();
    $draft->update(['status' => PublishStatus::Draft]);
    $live = Trip::published()->first();

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee('<loc>'.url('/trips/'.$live->slug).'</loc>', false)
        ->assertSee('<loc>'.url('/ar/trips/'.$live->slug).'</loc>', false)
        ->assertSee('hreflang="ar"', false)
        ->assertDontSee('/trips/'.$draft->slug.'<', false);
});

it('refreshes the sitemap when a trip changes', function () {
    $this->get('/sitemap.xml');
    $trip = Trip::published()->first();
    $trip->update(['status' => PublishStatus::Draft]);

    $this->get('/sitemap.xml')->assertDontSee('<loc>'.url('/trips/'.$trip->slug).'</loc>', false);
});

it('blocks search engines outside production', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    $this->get('/')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
});

it('opens to search engines in production when indexing is allowed', function () {
    app()->detectEnvironment(fn () => 'production');
    app(SeoSettings::class)->fill(['allow_indexing' => true])->save();

    $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    $this->get('/')->assertDontSee('noindex', false);
});

it('describes trips with structured data', function () {
    $trip = Trip::where('slug', 'classic-egypt-cairo-luxor-aswan')->first();
    $html = $this->get('/trips/'.$trip->slug)->getContent();

    preg_match_all('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m);
    $types = collect($m[1])->map(fn ($json) => json_decode($json, true)['@type'] ?? null);

    expect($types)->toContain('TouristTrip', 'BreadcrumbList', 'TravelAgency');
    $tripSchema = collect($m[1])->map(fn ($j) => json_decode($j, true))->firstWhere('@type', 'TouristTrip');
    expect($tripSchema['offers']['price'])->toBe('64500.00')
        ->and($tripSchema)->not->toHaveKey('aggregateRating'); // no approved reviews yet, so no rating claimed
});

it('uses the trip meta fields for title and description', function () {
    $trip = Trip::first();
    $trip->update(['meta_title' => ['en' => 'Custom SEO title'], 'meta_description' => ['en' => 'Custom description for search.']]);

    $this->get('/trips/'.$trip->slug)
        ->assertSee('<title>Custom SEO title | Pharos</title>', false)
        ->assertSee('content="Custom description for search."', false);
});

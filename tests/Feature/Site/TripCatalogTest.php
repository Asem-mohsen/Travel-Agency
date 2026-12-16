<?php

use App\Models\Trip;
use App\Queries\TripCatalogQuery;

beforeEach(fn () => seedSite());

it('filters trips by destination', function () {
    $response = $this->get('/trips?destination=siwa-oasis')->assertOk();

    $siwa = Trip::published()->whereHas('destinations', fn ($q) => $q->where('slug', 'siwa-oasis'))->pluck('title');
    $other = Trip::published()->whereDoesntHave('destinations', fn ($q) => $q->where('slug', 'siwa-oasis'))->pluck('title');

    expect($siwa)->not->toBeEmpty();
    $siwa->each(fn ($title) => $response->assertSee($title));
    $other->each(fn ($title) => $response->assertDontSee($title));
});

it('filters trips by category, duration and price together', function () {
    $response = $this->get('/trips?category[]=nile-cruises&duration=5-7&price=30000-75000')->assertOk();

    $response->assertSee('Nile Cruise: Luxor to Aswan');
    $response->assertDontSee('Pyramids, Sphinx &amp; Saqqara Private Day', false);
});

it('searches titles in English and Arabic', function () {
    $this->get('/trips?q=simbel')->assertOk()->assertSee('Abu Simbel');
    $this->get('/ar/trips?q='.urlencode('أبو سمبل'))->assertOk()->assertSee('أبو سمبل');
});

it('sorts trips by price', function () {
    $html = $this->get('/trips?sort=price-asc')->getContent();
    [$cheapest, $next] = Trip::published()->get()->sortBy(fn ($t) => $t->effectivePrice())->values()->take(2)->all();

    expect(strpos($html, e($cheapest->title)))->toBeLessThan(strpos($html, e($next->title)));

    $this->get('/trips?sort=price-desc')->assertSee('Family Nile')->assertDontSee(e($cheapest->title), false);
});

it('puts every published trip in exactly one price range', function () {
    $counts = collect(array_keys(TripCatalogQuery::PRICES))
        ->map(fn ($range) => app(TripCatalogQuery::class)->query(['q' => '', 'destination' => '', 'category' => [], 'duration' => '', 'price' => $range, 'sort' => 'popular'])->count());

    expect($counts->sum())->toBe(Trip::published()->count());
});

it('ignores unknown filter values instead of failing', function () {
    $this->get('/trips?sort=drop-table&duration=99&price=free&category=notarray')->assertOk();
});

it('shows a helpful empty state when nothing matches', function () {
    $this->get('/trips?q=zzzz-no-match')->assertOk()->assertSee(__('site.trips.empty.title'));
});

it('keeps filters in pagination links', function () {
    $this->get('/trips?sort=newest')->assertOk()->assertSee('sort=newest&amp;page=2', false);
});

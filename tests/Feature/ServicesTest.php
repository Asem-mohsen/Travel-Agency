<?php

use App\Enums\PriceBasis;
use App\Models\Trip;
use App\Services\BookingService;
use App\Services\ReferenceGenerator;

beforeEach(fn () => seedSite());

it('creates unique, readable references without confusable characters', function () {
    $refs = app(ReferenceGenerator::class);

    expect($refs->booking())->toMatch('/^PH-[2-9ABCDEFGHJKMNPQRSTUVWXYZ]{5}$/')
        ->and($refs->tripRequest())->toStartWith('PH-T-')
        ->and($refs->inquiry())->toStartWith('PH-C-');
});

it('estimates per-person and per-group prices', function () {
    $service = app(BookingService::class);
    $trip = Trip::first();
    $trip->update(['price' => 100, 'discount_price' => 80, 'price_basis' => PriceBasis::PerPerson]);

    expect($service->estimate($trip->fresh(), 2, 1))->toBe(240.0);

    $trip->update(['price_basis' => PriceBasis::PerGroup]);
    expect($service->estimate($trip->fresh(), 6, 2))->toBe(80.0);
});

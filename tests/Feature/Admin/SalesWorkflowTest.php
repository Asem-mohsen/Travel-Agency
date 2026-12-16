<?php

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Filament\Resources\Bookings\Pages\ViewBooking;
use App\Models\Booking;
use App\Models\Trip;
use App\Services\BookingService;
use App\Support\Permissions;
use Illuminate\Support\Str;
use Livewire\Livewire;

beforeEach(function () {
    seedSite();
    $trip = Trip::first();
    $make = fn (array $extra = []) => Booking::create([
        'reference' => 'PH-'.strtoupper(Str::random(5)), 'bookable_type' => 'trip', 'bookable_id' => $trip->id,
        'customer_name' => 'Guest', 'email' => 'guest@example.com', 'phone' => '+20 100 000 0000',
        'adults' => 2, 'children' => 0, 'status' => BookingStatus::New, 'source' => 'website', 'locale' => 'en', 'currency' => 'USD',
    ] + $extra);
    $this->agent = staff(Permissions::ROLE_SALES_AGENT);
    $this->otherAgent = staff(Permissions::ROLE_SALES_AGENT);
    $this->mine = $make(['assigned_to' => $this->agent->id]);
    $this->theirs = $make(['assigned_to' => $this->otherAgent->id]);
    $this->unassigned = $make();
});

it('shows a sales agent their own and unassigned bookings only', function () {
    $this->actingAs($this->agent);

    Livewire::test(ListBookings::class)
        ->assertCanSeeTableRecords([$this->mine, $this->unassigned])
        ->assertCanNotSeeTableRecords([$this->theirs]);

    $this->get(BookingResource::getUrl('view', ['record' => $this->theirs]))->assertNotFound();
});

it('lets a manager see every booking', function () {
    $this->actingAs(staff(Permissions::ROLE_MANAGER));

    Livewire::test(ListBookings::class)->assertCanSeeTableRecords([$this->mine, $this->theirs, $this->unassigned]);
});

it('records status changes in the booking history', function () {
    $this->actingAs($this->agent);

    Livewire::test(ViewBooking::class, ['record' => $this->mine->getRouteKey()])
        ->callAction('changeStatus', ['status' => BookingStatus::Confirmed->value])
        ->assertHasNoActionErrors();

    expect($this->mine->fresh()->status)->toBe(BookingStatus::Confirmed)
        ->and($this->mine->activitiesAsSubject()->latest('id')->first()->causer_id)->toBe($this->agent->id);
});

it('assigns phone bookings to the staff member who records them', function () {
    $manager = staff(Permissions::ROLE_MANAGER);

    $booking = app(BookingService::class)->record(Trip::first(), [
        'customer_name' => 'Walk-in', 'email' => 'walkin@example.com', 'phone' => '+20 100 000 0001', 'adults' => 1,
    ], $manager);

    expect($booking)->assigned_to->toBe($manager->id)->status->toBe(BookingStatus::Contacted);
});

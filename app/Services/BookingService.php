<?php

namespace App\Services;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\PriceBasis;
use App\Events\SubmissionReceived;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Trip;
use App\Models\TripDeparture;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Booking requests for trips and activities. Nothing is charged: staff confirm each request by hand. */
class BookingService
{
    public function __construct(private ReferenceGenerator $references) {}

    /** A request sent from the website. */
    public function submit(Trip|Activity $bookable, array $data, string $locale, ?string $ip): Booking
    {
        $booking = DB::transaction(fn () => $this->create($bookable, $data, [
            'status' => BookingStatus::New,
            'source' => BookingSource::Website,
            'locale' => $locale,
            'ip_address' => $ip,
        ]));

        SubmissionReceived::dispatch($booking);

        return $booking;
    }

    /** A booking taken by phone or WhatsApp and typed in by staff. It is assigned to whoever records it. */
    public function record(Trip|Activity $bookable, array $data, User $staff): Booking
    {
        return DB::transaction(fn () => $this->create($bookable, $data, [
            'status' => BookingStatus::Contacted,
            'source' => $data['source'] ?? BookingSource::Admin,
            'locale' => 'en',
            'assigned_to' => $staff->id,
        ]));
    }

    public function estimate(Trip|Activity $bookable, int $adults, int $children, ?TripDeparture $departure = null): float
    {
        $unit = $departure?->price_override !== null ? (float) $departure->price_override : $bookable->effectivePrice();

        if ($bookable instanceof Trip && $bookable->price_basis === PriceBasis::PerGroup) {
            return $unit;
        }

        return round($unit * ($adults + $children), 2);
    }

    private function create(Trip|Activity $bookable, array $data, array $extra): Booking
    {
        $adults = (int) ($data['adults'] ?? 1);
        $children = (int) ($data['children'] ?? 0);
        $departure = $this->departure($bookable, $data['trip_departure_id'] ?? null);

        return Booking::create([
            'reference' => $this->references->booking(),
            'bookable_type' => $bookable->getMorphClass(),
            'bookable_id' => $bookable->getKey(),
            'trip_departure_id' => $departure?->id,
            'customer_name' => $data['customer_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'country' => $data['country'] ?? null,
            'adults' => $adults,
            'children' => $children,
            'preferred_date' => $departure?->starts_on ?? ($data['preferred_date'] ?? null),
            'notes' => $data['notes'] ?? null,
            'estimated_total' => $this->estimate($bookable, $adults, $children, $departure),
            'currency' => $bookable->currency,
            ...$extra,
        ]);
    }

    private function departure(Trip|Activity $bookable, mixed $id): ?TripDeparture
    {
        if (! $id) {
            return null;
        }

        $departure = $bookable instanceof Trip ? $bookable->departures()->find($id) : null;

        if (! $departure?->isBookable()) {
            throw ValidationException::withMessages(['trip_departure_id' => __('site.validation.departure_unavailable')]);
        }

        return $departure;
    }
}

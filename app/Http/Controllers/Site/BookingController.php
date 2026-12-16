<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreBookingRequest;
use App\Models\Activity;
use App\Models\Trip;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

/** Booking requests. Nothing is charged online: staff confirm availability and payment by email or WhatsApp. */
class BookingController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    public function storeTrip(StoreBookingRequest $request, Trip $trip): RedirectResponse
    {
        abort_unless($trip->isPublished(), 404);

        return $this->store($request, $trip, lroute('trips.show', $trip));
    }

    public function storeActivity(StoreBookingRequest $request, Activity $activity): RedirectResponse
    {
        abort_unless($activity->isPublished(), 404);

        return $this->store($request, $activity, lroute('activities.show', $activity));
    }

    private function store(StoreBookingRequest $request, Trip|Activity $bookable, string $back): RedirectResponse
    {
        try {
            $booking = $this->bookings->submit($bookable, $request->bookingData(), app()->getLocale(), $request->ip());
        } catch (ValidationException $e) {
            throw $e->errorBag('booking')->redirectTo($back.'#book');
        }

        return redirect()->to($back.'#book')->with('booking', [
            'reference' => $booking->reference,
            'email' => $booking->email,
        ]);
    }
}

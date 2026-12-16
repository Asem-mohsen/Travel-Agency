<?php

namespace App\Services;

use App\Enums\TripRequestStatus;
use App\Events\SubmissionReceived;
use App\Models\TripRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/** Custom trips from the Plan Your Trip form. */
class TripRequestService
{
    public function __construct(private ReferenceGenerator $references) {}

    public function submit(array $data, string $locale, ?string $ip): TripRequest
    {
        $request = DB::transaction(function () use ($data, $locale, $ip) {
            $request = TripRequest::create([
                ...Arr::except($data, ['destinations']),
                'reference' => $this->references->tripRequest(),
                'status' => TripRequestStatus::New,
                'locale' => $locale,
                'ip_address' => $ip,
            ]);
            $request->destinations()->sync($data['destinations'] ?? []);

            return $request;
        });

        SubmissionReceived::dispatch($request);

        return $request;
    }
}

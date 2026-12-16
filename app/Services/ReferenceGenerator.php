<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\TripRequest;
use Illuminate\Database\Eloquent\Model;

/** Short, unambiguous references customers can quote on the phone: PH-7K3QX, PH-T-4MZ2A, PH-C-9XW3D. */
class ReferenceGenerator
{
    private const ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

    public function booking(): string
    {
        return $this->unique(Booking::class, 'PH-');
    }

    public function tripRequest(): string
    {
        return $this->unique(TripRequest::class, 'PH-T-');
    }

    public function inquiry(): string
    {
        return $this->unique(ContactInquiry::class, 'PH-C-');
    }

    /** @param class-string<Model> $model */
    private function unique(string $model, string $prefix): string
    {
        do {
            $reference = $prefix.$this->random(5);
        } while ($model::withTrashed()->where('reference', $reference)->exists());

        return $reference;
    }

    private function random(int $length): string
    {
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
        }

        return $out;
    }
}

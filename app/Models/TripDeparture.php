<?php

namespace App\Models;

use App\Enums\DepartureStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripDeparture extends Model
{
    use HasFactory;

    protected $fillable = ['trip_id', 'starts_on', 'ends_on', 'seats_total', 'seats_left', 'price_override', 'status'];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'price_override' => 'decimal:2',
            'status' => DepartureStatus::class,
        ];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function isBookable(): bool
    {
        return in_array($this->status, [DepartureStatus::Open, DepartureStatus::FewLeft], true)
            && $this->starts_on->isFuture();
    }
}

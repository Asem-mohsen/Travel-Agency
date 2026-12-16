<?php

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Concerns\HasSalesWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, HasSalesWorkflow, SoftDeletes;

    protected $fillable = [
        'reference', 'bookable_type', 'bookable_id', 'trip_departure_id', 'customer_name', 'email', 'phone', 'country',
        'adults', 'children', 'preferred_date', 'notes', 'status', 'assigned_to', 'estimated_total', 'currency',
        'locale', 'source', 'ip_address', 'confirmed_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'source' => BookingSource::class,
            'preferred_date' => 'date',
            'estimated_total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function bookable(): MorphTo
    {
        return $this->morphTo()->withTrashed();
    }

    public function departure(): BelongsTo
    {
        return $this->belongsTo(TripDeparture::class, 'trip_departure_id');
    }

    public function travelers(): int
    {
        return $this->adults + $this->children;
    }
}

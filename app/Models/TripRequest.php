<?php

namespace App\Models;

use App\Enums\Accommodation;
use App\Enums\BudgetRange;
use App\Enums\TripRequestStatus;
use App\Models\Concerns\HasSalesWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TripRequest extends Model
{
    use HasFactory, HasSalesWorkflow, SoftDeletes;

    protected $fillable = [
        'reference', 'arrival_date', 'departure_date', 'adults', 'children', 'budget_range', 'accommodation',
        'other_destinations', 'experiences', 'name', 'email', 'phone', 'requirements', 'status', 'assigned_to',
        'next_follow_up_at', 'locale', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'arrival_date' => 'date',
            'departure_date' => 'date',
            'experiences' => 'array',
            'budget_range' => BudgetRange::class,
            'accommodation' => Accommodation::class,
            'status' => TripRequestStatus::class,
            'next_follow_up_at' => 'datetime',
        ];
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class);
    }

    public function nights(): int
    {
        return (int) $this->arrival_date->diffInDays($this->departure_date);
    }
}

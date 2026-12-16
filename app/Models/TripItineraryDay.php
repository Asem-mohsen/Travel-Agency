<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class TripItineraryDay extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = ['trip_id', 'day_number', 'title', 'location', 'description', 'meals', 'overnight'];

    public array $translatable = ['title', 'location', 'description', 'overnight'];

    protected function casts(): array
    {
        return ['meals' => 'array'];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}

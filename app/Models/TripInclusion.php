<?php

namespace App\Models;

use App\Enums\InclusionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class TripInclusion extends Model
{
    use HasTranslations;

    protected $fillable = ['trip_id', 'type', 'text', 'sort_order'];

    public array $translatable = ['text'];

    protected function casts(): array
    {
        return ['type' => InclusionType::class];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}

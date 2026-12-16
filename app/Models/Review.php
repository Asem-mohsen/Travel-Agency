<?php

namespace App\Models;

use App\Enums\ReviewSource;
use App\Enums\ReviewStatus;
use App\Observers\ClearsSiteCache;
use App\Observers\ReviewObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[ObservedBy([ReviewObserver::class, ClearsSiteCache::class])]
class Review extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'trip_id', 'activity_id', 'customer_name', 'email', 'country', 'rating', 'title', 'body', 'locale',
        'travelled_on', 'source', 'status', 'is_featured', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'travelled_on' => 'date',
            'source' => ReviewSource::class,
            'status' => ReviewStatus::class,
            'is_featured' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile()->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('avatar')->width(160)->height(160)->format('webp');
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', ReviewStatus::Approved);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function subjectTitle(): ?string
    {
        return $this->trip?->title ?? $this->activity?->title;
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/u', trim($this->customer_name)))
            ->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }
}

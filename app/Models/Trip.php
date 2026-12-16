<?php

namespace App\Models;

use App\Enums\BookingMode;
use App\Enums\InclusionType;
use App\Enums\PriceBasis;
use App\Enums\PublishStatus;
use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasPublishing;
use App\Observers\ClearsSiteCache;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

#[ObservedBy(ClearsSiteCache::class)]
class Trip extends Model implements HasMedia
{
    use HasFactory, HasImages, HasPublishing, HasTranslations, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'summary', 'overview', 'highlights', 'duration_days', 'duration_nights', 'price', 'discount_price',
        'currency', 'price_basis', 'max_group_size', 'private_available', 'meeting_point', 'meeting_lat', 'meeting_lng',
        'important_info', 'booking_mode', 'status', 'is_featured', 'published_at', 'sort_order', 'meta_title', 'meta_description',
    ];

    public array $translatable = ['title', 'summary', 'overview', 'highlights', 'meeting_point', 'important_info', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'rating_avg' => 'decimal:2',
            'price_basis' => PriceBasis::class,
            'booking_mode' => BookingMode::class,
            'status' => PublishStatus::class,
            'is_featured' => 'boolean',
            'private_available' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
        $this->addMediaCollection('gallery')->acceptsMimeTypes(self::IMAGE_MIMES);
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class)->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function itineraryDays(): HasMany
    {
        return $this->hasMany(TripItineraryDay::class)->orderBy('day_number');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(TripInclusion::class)->orderBy('sort_order');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(TripDeparture::class)->orderBy('starts_on');
    }

    public function upcomingDepartures(): HasMany
    {
        return $this->departures()->whereDate('starts_on', '>=', today())->where('status', '!=', 'cancelled');
    }

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function primaryCategory(): ?Category
    {
        return $this->categories->sortBy('sort_order')->first();
    }

    public function included()
    {
        return $this->inclusions->where('type', InclusionType::Included);
    }

    public function excluded()
    {
        return $this->inclusions->where('type', InclusionType::Excluded);
    }

    public function routeDestinations(): string
    {
        return $this->destinations->map(fn (Destination $d) => $d->name)->implode(' · ');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Models\Concerns\HasImages;
use App\Models\Concerns\HasPublishing;
use App\Observers\ClearsSiteCache;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

#[ObservedBy(ClearsSiteCache::class)]
class Activity extends Model implements HasMedia
{
    use HasFactory, HasImages, HasPublishing, HasTranslations, SoftDeletes;

    protected $fillable = [
        'destination_id', 'category_id', 'title', 'slug', 'summary', 'description', 'duration_label', 'duration_minutes',
        'price', 'discount_price', 'currency', 'requirements', 'included', 'availability', 'min_age', 'status',
        'is_featured', 'published_at', 'sort_order', 'meta_title', 'meta_description',
    ];

    public array $translatable = ['title', 'summary', 'description', 'duration_label', 'requirements', 'included', 'availability', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'discount_price' => 'decimal:2',
            'rating_avg' => 'decimal:2',
            'status' => PublishStatus::class,
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
        $this->addMediaCollection('gallery')->acceptsMimeTypes(self::IMAGE_MIMES);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class);
    }

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Observers\ClearsSiteCache;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

#[ObservedBy(ClearsSiteCache::class)]
class Destination extends Model implements HasMedia
{
    use HasFactory, HasImages, HasTranslations, SoftDeletes;

    protected $fillable = ['name', 'slug', 'summary', 'description', 'is_featured', 'is_published', 'sort_order', 'meta_title', 'meta_description'];

    public array $translatable = ['name', 'summary', 'description', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_published' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
        $this->addMediaCollection('gallery')->acceptsMimeTypes(self::IMAGE_MIMES);
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class)->withPivot('sort_order');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

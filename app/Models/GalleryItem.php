<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Observers\ClearsSiteCache;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

#[ObservedBy(ClearsSiteCache::class)]
class GalleryItem extends Model implements HasMedia
{
    use HasImages, HasTranslations;

    protected $fillable = ['caption', 'destination_id', 'sort_order', 'is_published'];

    public array $translatable = ['caption'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use App\Observers\ClearsSiteCache;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

#[ObservedBy(ClearsSiteCache::class)]
class HomepageSection extends Model implements HasMedia
{
    use HasImages, HasTranslations;

    public const KEYS = ['hero', 'destinations', 'trips', 'activities', 'why_us', 'plan_cta', 'testimonials', 'gallery', 'final_cta'];

    protected $fillable = ['key', 'is_enabled', 'sort_order', 'eyebrow', 'title', 'subtitle', 'cta_label', 'cta_url'];

    public array $translatable = ['eyebrow', 'title', 'subtitle', 'cta_label'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile()->acceptsMimeTypes(self::IMAGE_MIMES);
    }
}

<?php

namespace App\Models\Concerns;

use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/** Spatie media plus the WebP sizes every public image needs. */
trait HasImages
{
    use InteractsWithMedia;

    public const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->fit(Fit::Crop, 480, 360)->format('webp')->quality(80);
        $this->addMediaConversion('card')->fit(Fit::Max, 960, 960)->format('webp')->quality(80);
        $this->addMediaConversion('large')->fit(Fit::Max, 1920, 1920)->format('webp')->quality(82);
    }

    /** URL of the first image in a collection, at a conversion size, or null when there is none. */
    public function imageUrl(string $collection = 'cover', string $conversion = 'card'): ?string
    {
        $media = $this->getFirstMedia($collection);

        if (! $media) {
            return null;
        }

        return $media->hasGeneratedConversion($conversion) ? $media->getUrl($conversion) : $media->getUrl();
    }
}

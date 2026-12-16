<?php

namespace App\Settings;

use App\Support\Localized;
use Spatie\LaravelSettings\Settings;

class SeoSettings extends Settings
{
    /** @var array<string, string> English and Arabic text keyed by locale */
    public array $meta_title;

    /** @var array<string, string> English and Arabic text keyed by locale */
    public array $meta_description;

    public ?string $og_image_path;

    public bool $allow_indexing;

    /** GA4 measurement id; the tag loads only after visitors accept analytics cookies. */
    public ?string $google_analytics_id;

    public static function group(): string
    {
        return 'seo';
    }

    public function metaTitle(): ?string
    {
        return Localized::pick($this->meta_title);
    }

    public function metaDescription(): ?string
    {
        return Localized::pick($this->meta_description);
    }
}

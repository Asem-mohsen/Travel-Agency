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

    /** GA4 measurement id. Loads with Consent Mode v2: cookieless until the visitor accepts the banner. */
    public ?string $google_analytics_id;

    /** Optional GTM container id. When set, GTM loads instead of gtag.js and receives the same dataLayer events. */
    public ?string $google_tag_manager_id;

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

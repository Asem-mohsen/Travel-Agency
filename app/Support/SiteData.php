<?php

namespace App\Support;

use App\Models\Destination;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use App\Settings\SeoSettings;
use App\Settings\SocialSettings;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/** Everything the site layout needs on every page, resolved once per request. Shared to views as $site. */
class SiteData
{
    private ?Collection $destinations = null;

    public function __construct(
        public GeneralSettings $brand,
        public ContactSettings $contact,
        public SocialSettings $social,
        public SeoSettings $seo,
    ) {}

    public function name(): string
    {
        return $this->brand->brand_name;
    }

    public function logoUrl(): ?string
    {
        return $this->brand->logo_path ? Storage::disk('public')->url($this->brand->logo_path) : null;
    }

    public function faviconUrl(): ?string
    {
        return $this->brand->favicon_path ? Storage::disk('public')->url($this->brand->favicon_path) : null;
    }

    public function ogImageUrl(): ?string
    {
        return $this->seo->og_image_path ? Storage::disk('public')->url($this->seo->og_image_path) : null;
    }

    public function isRtl(): bool
    {
        return Locale::isRtl();
    }

    public function allowIndexing(): bool
    {
        return app()->isProduction() && $this->seo->allow_indexing;
    }

    /** Published destinations for the footer and search, loaded once per request. */
    public function destinations(): Collection
    {
        return $this->destinations ??= Destination::published()->ordered()->get(['id', 'name', 'slug']);
    }

    /** Validated hex colours for the inline CSS variables. */
    public function cssVariables(): string
    {
        $hex = fn (string $value, string $fallback) => preg_match('/^#[0-9A-Fa-f]{6}$/', $value) ? $value : $fallback;

        return '--brand-primary: '.$hex($this->brand->primary_color, '#163A38').'; --brand-accent: '.$hex($this->brand->accent_color, '#B8893B').';';
    }
}

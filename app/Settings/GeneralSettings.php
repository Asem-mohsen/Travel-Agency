<?php

namespace App\Settings;

use App\Support\Localized;
use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string $brand_name;

    /** @var array<string, string> English and Arabic text keyed by locale */
    public array $tagline;

    public ?string $logo_path;

    public ?string $favicon_path;

    public string $primary_color;

    public string $accent_color;

    public string $default_currency;

    public ?string $licence_number;

    public static function group(): string
    {
        return 'general';
    }

    public function tagline(): ?string
    {
        return Localized::pick($this->tagline);
    }
}

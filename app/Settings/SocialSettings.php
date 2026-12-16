<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SocialSettings extends Settings
{
    public ?string $instagram;

    public ?string $facebook;

    public ?string $tiktok;

    public ?string $youtube;

    public ?string $tripadvisor;

    public static function group(): string
    {
        return 'social';
    }

    /** @return array<string, string> network => url, only the ones that are set */
    public function links(): array
    {
        return array_filter([
            'instagram' => $this->instagram,
            'facebook' => $this->facebook,
            'tiktok' => $this->tiktok,
            'youtube' => $this->youtube,
            'tripadvisor' => $this->tripadvisor,
        ]);
    }
}

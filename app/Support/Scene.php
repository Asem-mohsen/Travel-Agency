<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\Destination;
use App\Models\Trip;

/** Picks the illustrated stand-in for a record that has no uploaded photo yet. */
class Scene
{
    private const DESTINATIONS = [
        'cairo-giza' => 'giza', 'luxor' => 'luxor', 'aswan' => 'aswan', 'hurghada' => 'redsea',
        'sharm-el-sheikh' => 'sharm', 'siwa-oasis' => 'siwa', 'alexandria' => 'alex', 'white-desert' => 'whitedesert',
    ];

    private const RECORDS = [
        'nile-cruise-luxor-to-aswan' => 'aswan', 'family-nile-and-red-sea-holiday' => 'felucca',
        'islamic-and-coptic-cairo-walk' => 'cairo', 'luxor-west-bank-valley-of-the-kings' => 'luxor',
        'hot-air-balloon-over-luxor' => 'balloon', 'scuba-diving-ras-mohammed' => 'dive', 'discover-scuba-in-hurghada' => 'dive',
        'felucca-sailing-at-sunset' => 'felucca', 'camel-ride-at-the-pyramids' => 'camel', 'nile-dinner-cruise' => 'dinner',
        'quad-biking-at-sunset' => 'quad', 'desert-safari-and-bedouin-dinner' => 'camel', 'egyptian-cooking-class' => 'culture',
        'sound-and-light-at-the-pyramids' => 'giza', 'abu-simbel-by-air' => 'luxor', 'snorkeling-at-giftun-island' => 'redsea',
    ];

    private const CATEGORIES = ['water' => 'redsea', 'desert' => 'camel', 'nile' => 'felucca', 'air' => 'balloon', 'culture' => 'culture'];

    public static function for(mixed $record): string
    {
        return match (true) {
            $record instanceof Destination => self::DESTINATIONS[$record->slug] ?? 'giza',
            $record instanceof Trip => self::RECORDS[$record->slug] ?? self::DESTINATIONS[$record->destinations->first()?->slug] ?? 'giza',
            $record instanceof Activity => self::RECORDS[$record->slug] ?? self::CATEGORIES[$record->category?->slug] ?? self::DESTINATIONS[$record->destination?->slug] ?? 'giza',
            default => 'giza',
        };
    }
}

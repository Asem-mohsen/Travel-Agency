<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum Accommodation: string implements HasColor, HasLabel
{
    case Standard = 'standard';
    case Comfort = 'comfort';
    case Luxury = 'luxury';
    case NileCruise = 'nile_cruise';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Standard => 'gray',
            self::Comfort => 'gray',
            self::Luxury => 'gray',
            self::NileCruise => 'gray',
        };
    }
}

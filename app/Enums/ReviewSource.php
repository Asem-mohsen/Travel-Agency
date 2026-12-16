<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ReviewSource: string implements HasColor, HasLabel
{
    case Website = 'website';
    case Manual = 'manual';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Website => 'gray',
            self::Manual => 'gray',
        };
    }
}

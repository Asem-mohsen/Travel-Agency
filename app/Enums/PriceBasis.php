<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PriceBasis: string implements HasColor, HasLabel
{
    case PerPerson = 'per_person';
    case PerGroup = 'per_group';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PerPerson => 'gray',
            self::PerGroup => 'gray',
        };
    }
}

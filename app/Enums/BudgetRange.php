<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BudgetRange: string implements HasColor, HasLabel
{
    // Total trip budget in Egyptian pounds.
    case Under50k = 'under_50000';
    case From50kTo125k = '50000_125000';
    case From125kTo250k = '125000_250000';
    case Over250k = 'over_250000';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Under50k, self::From50kTo125k => 'gray',
            self::From125kTo250k, self::Over250k => 'info',
        };
    }
}

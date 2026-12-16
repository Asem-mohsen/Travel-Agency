<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BudgetRange: string implements HasColor, HasLabel
{
    case Under1000 = 'under_1000';
    case From1000To2500 = '1000_2500';
    case From2500To5000 = '2500_5000';
    case Over5000 = 'over_5000';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Under1000 => 'gray',
            self::From1000To2500 => 'gray',
            self::From2500To5000 => 'gray',
            self::Over5000 => 'gray',
        };
    }
}

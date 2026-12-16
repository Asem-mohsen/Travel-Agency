<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BookingMode: string implements HasColor, HasLabel
{
    case OnRequest = 'on_request';
    case FixedDates = 'fixed_dates';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::OnRequest => 'info',
            self::FixedDates => 'primary',
            self::Closed => 'gray',
        };
    }
}

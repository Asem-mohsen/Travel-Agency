<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DepartureStatus: string implements HasColor, HasLabel
{
    case Open = 'open';
    case FewLeft = 'few_left';
    case Full = 'full';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'success',
            self::FewLeft => 'warning',
            self::Full => 'danger',
            self::Cancelled => 'gray',
        };
    }
}

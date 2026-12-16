<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BookingSource: string implements HasColor, HasLabel
{
    case Website = 'website';
    case Admin = 'admin';
    case Whatsapp = 'whatsapp';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Website => 'gray',
            self::Admin => 'gray',
            self::Whatsapp => 'gray',
        };
    }
}

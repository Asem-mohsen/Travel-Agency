<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CategoryType: string implements HasColor, HasLabel
{
    case Trip = 'trip';
    case Activity = 'activity';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Trip => 'primary',
            self::Activity => 'info',
        };
    }
}

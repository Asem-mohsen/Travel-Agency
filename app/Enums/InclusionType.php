<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum InclusionType: string implements HasColor, HasLabel
{
    case Included = 'included';
    case Excluded = 'excluded';

    public function getLabel(): string
    {
        return __('enums.'.class_basename(self::class).'.'.$this->value);
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Included => 'success',
            self::Excluded => 'danger',
        };
    }
}

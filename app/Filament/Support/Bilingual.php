<?php

namespace App\Filament\Support;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;

/**
 * English and Arabic fields for one translatable attribute, side by side, so editors see both languages at once.
 * The Arabic field is right-to-left. English is required when the attribute is required; Arabic falls back to English.
 */
class Bilingual
{
    public static function text(string $name, string $label, bool $required = false, int $max = 255, bool $fillsSlug = false): Fieldset
    {
        return self::pair($name, $label, function (string $locale) use ($name, $max, $required, $fillsSlug) {
            $field = TextInput::make("{$name}.{$locale}")->maxLength($max)->required($required && $locale === 'en');

            return $fillsSlug && $locale === 'en' ? $field->live(onBlur: true)->afterStateUpdated(Columns::fillSlug()) : $field;
        });
    }

    public static function textarea(string $name, string $label, bool $required = false, int $rows = 3, ?string $helper = null): Fieldset
    {
        return self::pair($name, $label, fn (string $locale) => Textarea::make("{$name}.{$locale}")
            ->rows($rows)
            ->maxLength(5000)
            ->helperText($locale === 'en' ? $helper : null)
            ->required($required && $locale === 'en'));
    }

    public static function rich(string $name, string $label, bool $required = false): Fieldset
    {
        return self::pair($name, $label, fn (string $locale) => RichEditor::make("{$name}.{$locale}")
            ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']])
            ->required($required && $locale === 'en'), columns: 1);
    }

    private static function pair(string $name, string $label, \Closure $make, int $columns = 2): Fieldset
    {
        return Fieldset::make($label)
            ->columns(['default' => 1, 'lg' => $columns])
            ->schema([
                $make('en')->label('English'),
                $make('ar')->label('العربية')->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
            ]);
    }
}

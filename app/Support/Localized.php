<?php

namespace App\Support;

/** Picks the current locale's value from an ['en' => ..., 'ar' => ...] array, falling back to English. */
class Localized
{
    public static function pick(array|string|null $values, ?string $locale = null): ?string
    {
        if (! is_array($values)) {
            return $values;
        }

        $locale ??= app()->getLocale();

        return ($values[$locale] ?? null) ?: ($values[config('app.fallback_locale')] ?? null) ?: (collect($values)->filter()->first());
    }
}

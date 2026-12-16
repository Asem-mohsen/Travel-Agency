<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/** English lives at the site root, Arabic under /ar. Route names for Arabic carry an "ar." prefix. */
class Locale
{
    public static function supported(): array
    {
        return array_keys(config('pharos.locales'));
    }

    public static function isRtl(?string $locale = null): bool
    {
        return in_array($locale ?? app()->getLocale(), config('pharos.rtl_locales'), true);
    }

    public static function routeName(string $name, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'en' ? $name : "{$locale}.{$name}";
    }

    /** route() for the current (or a given) language. */
    public static function route(string $name, mixed $parameters = [], ?string $locale = null, bool $absolute = true): string
    {
        return route(self::routeName($name, $locale), $parameters, $absolute);
    }

    /** The current page in another language, keeping its parameters and query string. */
    public static function switchUrl(string $locale): string
    {
        $route = Route::current();
        $name = $route?->getName();

        if (! $name) {
            return self::route('home', [], $locale);
        }

        $base = preg_replace('/^('.implode('|', self::supported()).')\./', '', $name);
        $target = self::routeName($base, $locale);

        if (! Route::has($target)) {
            return self::route('home', [], $locale);
        }

        // Only real URL segments: route defaults (such as a page slug) must not leak into the query string.
        $url = route($target, array_intersect_key($route->parameters(), array_flip($route->parameterNames())));
        $query = request()->getQueryString();

        return $query ? $url.'?'.$query : $url;
    }

    /** Admin-entered link such as "/trips" made local to the current language. */
    public static function path(?string $path): ?string
    {
        if (! $path || ! str_starts_with($path, '/') || app()->getLocale() === 'en') {
            return $path ? url($path) : null;
        }

        return url('/'.app()->getLocale().($path === '/' ? '' : $path));
    }
}

<?php

use App\Support\Locale;

if (! function_exists('lroute')) {
    /** route() in the visitor's current language. */
    function lroute(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        return Locale::route($name, $parameters, null, $absolute);
    }
}

if (! function_exists('money')) {
    /** "$1,290" in English and "1,290 $" in Arabic; whole numbers drop the cents. */
    /** "EGP 64,500" in English, "64,500 ج.م" in Arabic. */
    function money(float|string|null $amount, string $currency = 'EGP'): string
    {
        [$prefix, $suffix] = money_affixes($currency);
        $amount = (float) $amount;

        return $prefix.number_format($amount, floor($amount) == $amount ? 0 : 2).$suffix;
    }
}

if (! function_exists('money_affixes')) {
    /** Text before and after the number for a currency in the current language. */
    function money_affixes(string $currency = 'EGP'): array
    {
        if (app()->getLocale() === 'ar') {
            return ['', ' '.(['EGP' => 'ج.م', 'USD' => 'دولار', 'EUR' => 'يورو'][$currency] ?? $currency)];
        }

        return [['USD' => '$', 'EUR' => '€'][$currency] ?? $currency.' ', ''];
    }
}

if (! function_exists('safe_html')) {
    /**
     * Rich text from the admin editor, limited to formatting tags. Event handlers, inline styles,
     * scripts and javascript: links are removed even though only trusted staff can write this content.
     */
    function safe_html(?string $html): string
    {
        if (! $html) {
            return '';
        }

        $html = strip_tags($html, '<p><br><h2><h3><h4><strong><b><em><i><u><s><ul><ol><li><a><blockquote><hr><figure><figcaption><img>');
        $html = preg_replace('/\s(on\w+|style|class|id)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s(href|src)\s*=\s*("|\')\s*(javascript|data|vbscript):[^"\']*\2/i', '', $html);

        return preg_replace('/<a\s(?![^>]*\brel=)/i', '<a rel="noopener" ', $html);
    }
}

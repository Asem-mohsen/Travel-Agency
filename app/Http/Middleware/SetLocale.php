<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use App\Support\SiteData;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next, string $locale = 'en'): Response
    {
        abort_unless(in_array($locale, Locale::supported(), true), 404);

        app()->setLocale($locale);
        View::share('site', app(SiteData::class));
        $response = $next($request);
        $response->headers->set('Content-Language', $locale);

        return $response;
    }
}

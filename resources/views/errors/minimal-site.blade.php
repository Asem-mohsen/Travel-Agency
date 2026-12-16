{{-- Error pages are rendered outside the locale middleware, so the language and shared site data are set here. --}}
@php
    if (request()->is('ar') || request()->is('ar/*')) {
        app()->setLocale('ar');
    }
    $title = __("site.errors.$code.title");
    $text = __("site.errors.$code.text");
    try {
        View::share('site', app(\App\Support\SiteData::class));
        $useSiteLayout = true;
    } catch (\Throwable) {
        $useSiteLayout = false; // database or settings unavailable: fall back to a bare page.
    }
@endphp
@if ($useSiteLayout)
    @include('errors.page', ['code' => $code, 'title' => $title, 'text' => $text])
@else
    <!DOCTYPE html>
    <html lang="{{ app()->getLocale() }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title }}</title>
    <style>body{font-family:system-ui,sans-serif;background:#FAF7F1;color:#1E1A15;display:grid;place-items:center;min-height:100vh;margin:0;text-align:center;padding:24px}</style></head>
    <body><main><p style="color:#8A6420;letter-spacing:.2em">{{ $code }}</p><h1>{{ $title }}</h1><p>{{ $text }}</p></main></body></html>
@endif

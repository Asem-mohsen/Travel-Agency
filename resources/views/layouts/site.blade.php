<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $site->isRtl() ? 'rtl' : 'ltr' }}" style="{{ $site->cssVariables() }}">
<head>
    <meta charset="utf-8">
    <script>document.documentElement.classList.add('js')</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#17140F">
    @include('partials.analytics-head')
    @include('partials.seo', ['seo' => $seo ?? []])
    @if ($site->faviconUrl())
        <link rel="icon" href="{{ $site->faviconUrl() }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('brand-mark.svg') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.schema-organization')
    @stack('head')
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-paper">{{ __('site.nav.skip') }}</a>
    <x-scene-defs />

    @include('partials.header', ['overHero' => $overHero ?? false, 'active' => $active ?? null])

    <main id="main" tabindex="-1" class="outline-none">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp-float')
    @include('partials.analytics')
    @stack('scripts')
</body>
</html>

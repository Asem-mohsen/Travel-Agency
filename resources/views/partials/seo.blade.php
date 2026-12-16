{{-- Title, description, canonical, hreflang, Open Graph and Twitter tags. Pages pass $seo = ['title', 'description', 'image', 'type']. --}}
@php
    $seo = $seo ?? [];
    $pageTitle = $seo['title'] ?? null;
    $title = $pageTitle ? $pageTitle.' | '.$site->name() : ($site->seo->metaTitle() ?: $site->name());
    $description = str($seo['description'] ?? $site->seo->metaDescription())->stripTags()->squish()->limit(160)->toString();
    $image = $seo['image'] ?? $site->ogImageUrl();
    $canonical = url()->current();
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach (\App\Support\Locale::supported() as $loc)
    <link rel="alternate" hreflang="{{ $loc }}" href="{{ \App\Support\Locale::switchUrl($loc) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ \App\Support\Locale::switchUrl('en') }}">
@unless ($site->allowIndexing())
    <meta name="robots" content="noindex, nofollow">
@endunless
<meta property="og:site_name" content="{{ $site->name() }}">
<meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_EG' : 'en_US' }}">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:image" content="{{ $image }}">
@endif
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">

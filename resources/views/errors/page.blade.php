@extends('layouts.site', ['seo' => ['title' => $title]])

@section('content')
    <section class="relative overflow-hidden">
        <div class="wrap flex min-h-[70vh] flex-col items-center justify-center py-20 text-center">
            <p class="eyebrow">{{ $code }}</p>
            <h1 class="display max-w-2xl text-[44px] md:text-[64px]">{{ $title }}</h1>
            <p class="mt-4 max-w-lg text-[17px] text-muted">{{ $text }}</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ lroute('home') }}" class="btn btn-dark">{{ __('site.errors.home') }}</a>
                <a href="{{ lroute('trips.index') }}" class="btn btn-line">{{ __('site.nav.trips') }}</a>
                <a href="{{ $site->contact->whatsappUrl() }}" class="btn btn-whatsapp" target="_blank" rel="noopener"><x-glyph name="whatsapp" /> WhatsApp</a>
            </div>
        </div>
    </section>
@endsection

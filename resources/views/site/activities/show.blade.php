@extends('layouts.site', ['seo' => [
    'title' => $activity->meta_title ?: $activity->title,
    'description' => $activity->meta_description ?: $activity->summary,
    'image' => $activity->imageUrl('cover', 'large'),
    'type' => 'product',
]])

@php
    $lines = fn (?string $text) => collect(preg_split('/\R/u', (string) $text))->map(fn ($l) => trim($l, " \t•-"))->filter()->values();
@endphp

@push('head')
    @php
        $schema = ['@context' => 'https://schema.org', '@type' => 'TouristAttraction', 'name' => $activity->title, 'description' => $activity->summary, 'url' => lroute('activities.show', $activity),
            'offers' => ['@type' => 'Offer', 'price' => number_format($activity->effectivePrice(), 2, '.', ''), 'priceCurrency' => $activity->currency]];
        if ($activity->destination) {
            $schema['address'] = ['@type' => 'PostalAddress', 'addressLocality' => $activity->destination->name, 'addressCountry' => 'EG'];
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('mobilebar', '1')

@section('content')
    @if ($preview)
        <div class="bg-gold px-4 py-2 text-center text-sm font-medium text-ink" role="status">{{ __('site.preview_notice') }}</div>
    @endif

    <div class="wrap pt-8 md:pt-12">
        <x-breadcrumbs :items="[__('site.activities.title') => lroute('activities.index'), $activity->title => null]" class="mb-6" />
        @if ($activity->category)
            <a href="{{ lroute('activities.index', ['category' => $activity->category->slug]) }}" class="mb-3 inline-block rounded-full bg-sand px-3 py-1 text-xs font-medium text-gold-text no-underline">{{ $activity->category->name }}</a>
        @endif
        <h1 class="display max-w-4xl text-[40px] md:text-[60px]">{{ $activity->title }}</h1>
        <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-[15px] text-muted">
            @if ($activity->destination)
                <li class="flex items-center gap-2"><x-glyph name="pin" size="18" /> <a href="{{ lroute('destinations.show', $activity->destination) }}" class="hover:text-body">{{ $activity->destination->name }}</a></li>
            @endif
            @if ($activity->duration_label)
                <li class="flex items-center gap-2"><x-glyph name="clock" size="18" /> {{ $activity->duration_label }}</li>
            @endif
            @if ($activity->min_age)
                <li class="flex items-center gap-2"><x-glyph name="users" size="18" /> {{ __('site.activities.min_age', ['age' => $activity->min_age]) }}</li>
            @endif
            @if ($activity->reviews_count)
                <li><x-rating :value="$activity->rating_avg" :count="$activity->reviews_count" /></li>
            @endif
        </ul>
    </div>

    <div class="wrap mt-8"><x-gallery :model="$activity" /></div>

    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_400px]">
        <div class="min-w-0 space-y-12">
            <section>
                <h2 class="display mb-4 text-[34px]">{{ __('site.activities.about') }}</h2>
                <div class="text-[17px] leading-relaxed whitespace-pre-line">{{ $activity->description ?: $activity->summary }}</div>
            </section>

            <div class="grid gap-10 md:grid-cols-2">
                @if (($included = $lines($activity->included))->isNotEmpty())
                    <section>
                        <h2 class="display mb-4 text-[28px]">{{ __('site.trips.included') }}</h2>
                        <ul class="space-y-2.5">
                            @foreach ($included as $line)
                                <li class="flex gap-3"><x-glyph name="check" size="20" class="mt-0.5 text-success" />{{ $line }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
                @if (($requirements = $lines($activity->requirements))->isNotEmpty())
                    <section>
                        <h2 class="display mb-4 text-[28px]">{{ __('site.activities.requirements') }}</h2>
                        <ul class="space-y-2.5">
                            @foreach ($requirements as $line)
                                <li class="flex gap-3"><span class="mt-2.5 size-1.5 shrink-0 rounded-full bg-gold"></span>{{ $line }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            @if ($activity->availability)
                <section>
                    <h2 class="display mb-4 text-[28px]">{{ __('site.activities.availability') }}</h2>
                    <p class="flex gap-3"><x-glyph name="calendar" class="mt-1 text-gold-text" /> {{ $activity->availability }}</p>
                </section>
            @endif

            <section id="reviews" class="scroll-mt-28">
                <h2 class="display mb-5 text-[34px]">{{ __('site.reviews.guest_reviews') }}</h2>
                @if ($reviews->isNotEmpty())
                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ($reviews as $review)
                            <x-review-card :review="$review" />
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">{{ __('site.reviews.none_yet') }}</p>
                @endif
            </section>
        </div>

        <aside class="lg:self-start" aria-label="{{ __('site.booking.title') }}">
            @include('partials.booking-form', ['bookable' => $activity, 'action' => lroute('activities.book', $activity)])
        </aside>
    </div>

    @if ($activity->trips->isNotEmpty())
        <section class="wrap pb-14">
            <h2 class="display mb-6 text-[34px]">{{ __('site.activities.in_trips') }}</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($activity->trips->take(3) as $t)
                    <x-mini-card :href="lroute('trips.show', $t)" :model="$t" :title="$t->title" :meta="trans_choice('site.trips.days', $t->duration_days, ['count' => $t->duration_days]).' · '.__('site.trips.from').' '.money($t->effectivePrice(), $t->currency)" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="wrap pb-20">
            <h2 class="display mb-6 text-[34px]">{{ __('site.activities.related') }}</h2>
            <div class="rail">
                @foreach ($related as $a)
                    <x-activity-card :activity="$a" class="shrink-0 basis-[72%] sm:basis-[280px]" />
                @endforeach
            </div>
        </section>
    @endif

    @unless (session('booking'))
        <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-4 border-t border-line bg-white/95 px-5 py-3 backdrop-blur lg:hidden">
            <div class="text-sm"><span class="text-muted">{{ __('site.trips.from') }}</span> <strong class="text-lg font-medium">{{ money($activity->effectivePrice(), $activity->currency) }}</strong></div>
            <a href="#book" class="btn btn-gold min-h-11 px-5">{{ __('site.booking.cta') }}</a>
        </div>
        <div class="h-16 lg:hidden"></div>
    @endunless
@endsection

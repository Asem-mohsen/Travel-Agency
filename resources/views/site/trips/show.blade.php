@extends('layouts.site', ['seo' => [
    'title' => $trip->meta_title ?: $trip->title,
    'description' => $trip->meta_description ?: $trip->summary,
    'image' => $trip->imageUrl('cover', 'large'),
    'type' => 'product',
]])

@php
    $category = $trip->primaryCategory();
    $bookable = $trip->upcomingDepartures->filter->isBookable();
    $lines = fn (?string $text) => collect(preg_split('/\R/u', (string) $text))->map(fn ($l) => trim($l, " \t•-"))->filter()->values();
@endphp

@push('head')
    @include('partials.schema-trip', ['trip' => $trip, 'reviews' => $reviews])
@endpush

@section('mobilebar', '1')

@section('content')
    @if ($preview)
        <div class="bg-gold px-4 py-2 text-center text-sm font-medium text-ink" role="status">{{ __('site.preview_notice') }}</div>
    @endif

    <div class="wrap pt-8 md:pt-12">
        <x-breadcrumbs :items="[__('site.trips.title') => lroute('trips.index'), $trip->title => null]" class="mb-6" />
        <div class="mb-3 flex flex-wrap gap-2">
            @foreach ($trip->categories->sortBy('sort_order')->take(2) as $c)
                <a href="{{ lroute('trips.index', ['category' => [$c->slug]]) }}" class="rounded-full bg-sand px-3 py-1 text-xs font-medium text-gold-text no-underline">{{ $c->name }}</a>
            @endforeach
            @if ($trip->private_available)
                <span class="rounded-full bg-sand px-3 py-1 text-xs font-medium text-gold-text">{{ __('site.trips.private_available') }}</span>
            @endif
        </div>
        <h1 class="display max-w-4xl text-[40px] md:text-[60px]">{{ $trip->title }}</h1>
        <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-[15px] text-muted">
            <li class="flex items-center gap-2"><x-glyph name="pin" size="18" /> {{ $trip->routeDestinations() }}</li>
            <li class="flex items-center gap-2"><x-glyph name="clock" size="18" /> {{ trans_choice('site.trips.days', $trip->duration_days, ['count' => $trip->duration_days]) }}@if ($trip->duration_nights) / {{ trans_choice('site.trips.nights', $trip->duration_nights, ['count' => $trip->duration_nights]) }}@endif</li>
            @if ($trip->max_group_size)
                <li class="flex items-center gap-2"><x-glyph name="users" size="18" /> {{ __('site.trips.max_group', ['count' => $trip->max_group_size]) }}</li>
            @endif
            @if ($trip->reviews_count)
                <li><a href="#reviews" class="flex items-center gap-2 no-underline hover:text-body"><x-rating :value="$trip->rating_avg" :count="$trip->reviews_count" /></a></li>
            @endif
        </ul>
    </div>

    <div class="wrap mt-8">
        <x-gallery :model="$trip" />
    </div>

    <div class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_400px]">
        <div class="min-w-0 space-y-14">
            <section aria-labelledby="overview">
                <h2 id="overview" class="display mb-4 text-[34px]">{{ __('site.trips.overview') }}</h2>
                <div class="text-[17px] leading-relaxed whitespace-pre-line">{{ $trip->overview ?: $trip->summary }}</div>
                @if (($highlights = $lines($trip->highlights))->isNotEmpty())
                    <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($highlights as $h)
                            <li class="flex gap-3"><x-glyph name="sparkle" size="18" class="mt-1 text-gold" />{{ $h }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>

            @if ($trip->itineraryDays->isNotEmpty())
                <section aria-labelledby="itinerary" x-data="{ open: [0], all: false, toggle(i) { this.open = this.open.includes(i) ? this.open.filter(x => x !== i) : [...this.open, i] } }">
                    <div class="mb-4 flex items-end justify-between gap-4">
                        <h2 id="itinerary" class="display text-[34px]">{{ __('site.trips.itinerary') }}</h2>
                        <button type="button" class="link-underline text-sm" x-cloak
                                @click="all = !all; open = all ? {{ json_encode(range(0, $trip->itineraryDays->count() - 1)) }} : []"
                                x-text="all ? @js(__('site.trips.collapse_all')) : @js(__('site.trips.expand_all'))">{{ __('site.trips.expand_all') }}</button>
                    </div>
                    <ol class="divide-y divide-line border-y border-line">
                        @foreach ($trip->itineraryDays as $i => $day)
                            <li>
                                <h3>
                                    <button type="button" class="flex w-full items-center gap-5 py-5 text-start" @click="toggle({{ $i }})" :aria-expanded="open.includes({{ $i }}).toString()" aria-controls="day-{{ $i }}">
                                        <span class="w-12 shrink-0 text-center text-xs leading-tight text-gold-text uppercase">{{ __('site.trips.day') }}<br><span class="display text-[28px] text-body">{{ $day->day_number }}</span></span>
                                        <span class="flex-1">
                                            <strong class="block text-[17px] font-medium">{{ $day->title }}</strong>
                                            @if ($day->location)<span class="text-sm text-muted">{{ $day->location }}</span>@endif
                                        </span>
                                        <x-glyph name="chevron-down" size="20" class="shrink-0 transition-transform" x-bind:class="open.includes({{ $i }}) && 'rotate-180'" />
                                    </button>
                                </h3>
                                <div id="day-{{ $i }}" x-show="open.includes({{ $i }})" x-collapse @if ($i > 0) x-cloak="js" @endif class="ps-[68px] pb-6">
                                    <p class="text-[16px] leading-relaxed">{{ $day->description }}</p>
                                    @if ($day->meals)
                                        <p class="mt-3 text-sm text-muted">{{ __('site.trips.meals') }}: {{ collect($day->meals)->map(fn ($m) => __('site.trips.meal.'.$m))->implode(' · ') }}</p>
                                    @endif
                                    @if ($day->overnight)
                                        <p class="mt-1 text-sm text-muted">{{ __('site.trips.overnight') }}: {{ $day->overnight }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            @if ($trip->inclusions->isNotEmpty())
                <section class="grid gap-10 md:grid-cols-2">
                    <div>
                        <h2 class="display mb-4 text-[30px]">{{ __('site.trips.included') }}</h2>
                        <ul class="space-y-2.5">
                            @foreach ($trip->included() as $item)
                                <li class="flex gap-3"><x-glyph name="check" size="20" class="mt-0.5 text-success" />{{ $item->text }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h2 class="display mb-4 text-[30px]">{{ __('site.trips.excluded') }}</h2>
                        <ul class="space-y-2.5">
                            @foreach ($trip->excluded() as $item)
                                <li class="flex gap-3"><x-glyph name="x" size="20" class="mt-0.5 text-muted" />{{ $item->text }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

            @if ($trip->meeting_point)
                <section aria-labelledby="meeting">
                    <h2 id="meeting" class="display mb-4 text-[34px]">{{ __('site.trips.meeting_point') }}</h2>
                    <div class="overflow-hidden rounded-[18px] border border-line bg-white">
                        @if ($trip->meeting_lat && $trip->meeting_lng)
                            {{-- Map loads only on request, so no third party is contacted until the visitor asks. --}}
                            <div x-data="{ show: false }" class="relative aspect-[16/7] bg-sand">
                                <template x-if="show">
                                    <iframe class="absolute inset-0 h-full w-full" loading="lazy" referrerpolicy="no-referrer"
                                            src="https://www.google.com/maps?q={{ $trip->meeting_lat }},{{ $trip->meeting_lng }}&z=14&output=embed" title="{{ __('site.trips.map_title') }}"></iframe>
                                </template>
                                <div x-show="!show" class="absolute inset-0 grid place-items-center">
                                    <button type="button" class="btn btn-line bg-white" @click="show = true"><x-glyph name="pin" size="18" /> {{ __('site.trips.show_map') }}</button>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-start gap-3 p-5">
                            <x-glyph name="pin" class="mt-1 text-gold-text" />
                            <div>
                                <p>{{ $trip->meeting_point }}</p>
                                @if ($trip->meeting_lat && $trip->meeting_lng)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $trip->meeting_lat }},{{ $trip->meeting_lng }}" target="_blank" rel="noopener" class="link-underline mt-2 inline-block text-sm">{{ __('site.trips.open_maps') }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            @if (($info = $lines($trip->important_info))->isNotEmpty())
                <section aria-labelledby="info">
                    <h2 id="info" class="display mb-4 text-[34px]">{{ __('site.trips.important_info') }}</h2>
                    <ul class="space-y-2.5">
                        @foreach ($info as $line)
                            <li class="flex gap-3"><span class="mt-2.5 size-1.5 shrink-0 rounded-full bg-gold"></span>{{ $line }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section aria-labelledby="dates">
                <h2 id="dates" class="display mb-4 text-[34px]">{{ __('site.trips.dates') }}</h2>
                @if ($trip->booking_mode === \App\Enums\BookingMode::FixedDates && $trip->upcomingDepartures->isNotEmpty())
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($trip->upcomingDepartures as $d)
                            @if ($d->isBookable())
                                <button type="button" class="rounded-2xl border border-line-strong bg-white p-4 text-start hover:border-body"
                                        @click="$dispatch('booking-date', {{ $d->id }}); document.getElementById('book').scrollIntoView({ behavior: 'smooth' })">
                                    <strong class="block font-medium">{{ $d->starts_on->translatedFormat('j M Y') }}</strong>
                                    <span class="text-sm {{ $d->status === \App\Enums\DepartureStatus::FewLeft ? 'text-gold-text' : 'text-muted' }}">
                                        {{ $d->status->getLabel() }}@if ($d->price_override) · {{ money($d->price_override, $trip->currency) }}@endif
                                    </span>
                                </button>
                            @else
                                <div class="rounded-2xl border border-line bg-paper p-4 text-muted">
                                    <strong class="block font-medium line-through">{{ $d->starts_on->translatedFormat('j M Y') }}</strong>
                                    <span class="text-sm">{{ $d->status->getLabel() }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <p class="mt-4 text-sm text-muted">{{ __('site.trips.dates_note_fixed') }}</p>
                @else
                    <p>{{ __('site.trips.dates_note_request') }}</p>
                @endif
            </section>

            <section id="reviews" aria-labelledby="reviews-title" class="scroll-mt-28">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                    <h2 id="reviews-title" class="display text-[34px]">{{ __('site.reviews.guest_reviews') }}</h2>
                    @if ($trip->reviews_count)
                        <x-rating :value="$trip->rating_avg" :count="$trip->reviews_count" />
                    @endif
                </div>
                @if ($reviews->isNotEmpty())
                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ($reviews as $review)
                            <x-review-card :review="$review" />
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">{{ __('site.reviews.none_yet') }}</p>
                @endif
                <a href="{{ lroute('reviews.index') }}#write" class="link-underline mt-5 inline-block">{{ __('site.reviews.write') }}</a>
            </section>
        </div>

        <aside class="lg:self-start" aria-label="{{ __('site.booking.title') }}">
            @include('partials.booking-form', ['bookable' => $trip, 'action' => lroute('trips.book', $trip), 'departures' => $trip->booking_mode === \App\Enums\BookingMode::FixedDates ? $bookable : collect()])
        </aside>
    </div>

    @if ($trip->activities->isNotEmpty())
        <section class="wrap pb-14">
            <h2 class="display mb-6 text-[34px]">{{ __('site.trips.add_experience') }}</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($trip->activities->take(3) as $a)
                    <x-mini-card :href="lroute('activities.show', $a)" :model="$a" :title="$a->title" :meta="$a->destination?->name.' · '.__('site.trips.from').' '.money($a->effectivePrice(), $a->currency)" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="wrap pb-20">
            <h2 class="display mb-6 text-[34px]">{{ __('site.trips.related') }}</h2>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($related as $t)
                    <x-mini-card :href="lroute('trips.show', $t)" :model="$t" :title="$t->title" :meta="trans_choice('site.trips.days', $t->duration_days, ['count' => $t->duration_days]).' · '.__('site.trips.from').' '.money($t->effectivePrice(), $t->currency)" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Mobile booking bar --}}
    @unless (session('booking'))
        <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-4 border-t border-line bg-white/95 px-5 py-3 backdrop-blur lg:hidden">
            <div class="text-sm"><span class="text-muted">{{ __('site.trips.from') }}</span> <strong class="text-lg font-medium">{{ money($trip->effectivePrice(), $trip->currency) }}</strong></div>
            <a href="#book" class="btn btn-gold min-h-11 px-5">{{ __('site.booking.cta') }}</a>
        </div>
        <div class="h-16 lg:hidden"></div>
    @endunless
@endsection

@extends('layouts.site', ['seo' => ['title' => __('site.trips.title'), 'description' => __('site.trips.intro')]])

@section('content')
    <x-banner :title="__('site.trips.title')" :text="__('site.trips.intro')" :crumbs="[__('site.trips.title') => null]" scene="luxor" />

    {{--
        A plain GET form: filters are links that can be shared, bookmarked and indexed, and work without JavaScript.
        With JavaScript, changing a filter submits the form straight away.
    --}}
    <section class="py-10 md:py-14" x-data="{ filtersOpen: false, view: localStorage.getItem('trips-view') || 'grid' }" x-init="$watch('view', v => localStorage.setItem('trips-view', v))">
        <form method="GET" action="{{ lroute('trips.index') }}" class="wrap" id="trip-filters" x-ref="form">
            <div class="mb-8 flex flex-wrap items-center gap-3 border-b border-line pb-6">
                <button type="button" class="btn btn-line min-h-12 lg:hidden" @click="filtersOpen = !filtersOpen" :aria-expanded="filtersOpen.toString()" aria-controls="trip-filter-panel">
                    <x-glyph name="filter" size="18" /> {{ __('site.trips.filters.title') }}
                    @if ($activeFilters)
                        <span class="grid size-6 place-items-center rounded-full bg-gold text-xs text-ink">{{ $activeFilters }}</span>
                    @endif
                </button>
                <div class="relative min-w-[220px] flex-1">
                    <label for="q" class="sr-only">{{ __('site.trips.search') }}</label>
                    <x-glyph name="search" size="18" class="pointer-events-none absolute start-4 top-1/2 -translate-y-1/2 text-muted" />
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" maxlength="80" placeholder="{{ __('site.trips.search_placeholder') }}" class="form-control ps-11">
                </div>
                <p class="text-sm text-muted" role="status">{{ trans_choice('site.trips.count', $trips->total(), ['count' => $trips->total()]) }}</p>
                <div class="flex items-center gap-2">
                    <label for="sort" class="text-sm text-muted">{{ __('site.trips.sort.label') }}</label>
                    <select id="sort" name="sort" class="form-control min-h-12 w-auto py-2" @change="$refs.form.requestSubmit()">
                        @foreach (\App\Queries\TripCatalogQuery::SORTS as $sort)
                            <option value="{{ $sort }}" @selected($filters['sort'] === $sort)>{{ __('site.trips.sort.'.$sort) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="hidden items-center rounded-full border border-line-strong p-1 md:flex" role="group" aria-label="{{ __('site.trips.layout') }}">
                    <button type="button" class="grid size-10 place-items-center rounded-full" :class="view === 'grid' && 'bg-ink text-paper'" @click="view = 'grid'" :aria-pressed="(view === 'grid').toString()" aria-label="{{ __('site.trips.grid') }}"><x-glyph name="grid" size="18" /></button>
                    <button type="button" class="grid size-10 place-items-center rounded-full" :class="view === 'list' && 'bg-ink text-paper'" @click="view = 'list'" :aria-pressed="(view === 'list').toString()" aria-label="{{ __('site.trips.list') }}"><x-glyph name="list" size="18" /></button>
                </div>
            </div>

            <div class="grid gap-10 lg:grid-cols-[260px_1fr]">
                <aside id="trip-filter-panel" class="lg:block" :class="filtersOpen ? 'block' : 'hidden'" aria-label="{{ __('site.trips.filters.title') }}">
                    <div class="space-y-8" @change="if ($event.target.name !== 'q') $refs.form.requestSubmit()">
                        <fieldset>
                            <legend class="mb-3 text-sm font-medium">{{ __('site.trips.filters.destination') }}</legend>
                            <div class="space-y-1">
                                <label class="flex min-h-10 cursor-pointer items-center gap-3 text-[15px]"><input type="radio" name="destination" value="" @checked($filters['destination'] === '') class="size-4 accent-[#17140f]"> {{ __('site.home.anywhere') }}</label>
                                @foreach ($destinations as $d)
                                    <label class="flex min-h-10 cursor-pointer items-center gap-3 text-[15px]"><input type="radio" name="destination" value="{{ $d->slug }}" @checked($filters['destination'] === $d->slug) class="size-4 accent-[#17140f]"> {{ $d->name }}</label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="mb-3 text-sm font-medium">{{ __('site.trips.filters.category') }}</legend>
                            <div class="space-y-1">
                                @foreach ($categories as $c)
                                    <label class="flex min-h-10 cursor-pointer items-center gap-3 text-[15px]"><input type="checkbox" name="category[]" value="{{ $c->slug }}" @checked(in_array($c->slug, $filters['category'], true)) class="size-4 rounded accent-[#17140f]"> {{ $c->name }}</label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="mb-3 text-sm font-medium">{{ __('site.trips.filters.duration') }}</legend>
                            <div class="flex flex-wrap gap-2">
                                <label><input type="radio" name="duration" value="" class="peer sr-only" @checked($filters['duration'] === '')><span class="pill">{{ __('site.common.any') }}</span></label>
                                @foreach (array_keys(\App\Queries\TripCatalogQuery::DURATIONS) as $key)
                                    <label><input type="radio" name="duration" value="{{ $key }}" class="peer sr-only" @checked($filters['duration'] === $key)><span class="pill">{{ __('site.trips.durations.'.$key) }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="mb-3 text-sm font-medium">{{ __('site.trips.filters.price') }}</legend>
                            <div class="flex flex-wrap gap-2">
                                <label><input type="radio" name="price" value="" class="peer sr-only" @checked($filters['price'] === '')><span class="pill">{{ __('site.common.any') }}</span></label>
                                @foreach (array_keys(\App\Queries\TripCatalogQuery::PRICES) as $key)
                                    <label><input type="radio" name="price" value="{{ $key }}" class="peer sr-only" @checked($filters['price'] === $key)><span class="pill">{{ __('site.trips.prices.'.$key) }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                        <div class="flex flex-wrap gap-3">
                            <noscript><button class="btn btn-dark">{{ __('site.trips.filters.apply') }}</button></noscript>
                            @if ($activeFilters || $filters['q'] !== '')
                                <a href="{{ lroute('trips.index') }}" class="btn btn-line">{{ __('site.trips.filters.clear') }}</a>
                            @endif
                        </div>
                    </div>
                </aside>

                <div>
                    @if ($trips->isEmpty())
                        <x-empty-state :title="__('site.trips.empty.title')" :text="__('site.trips.empty.text')">
                            <a href="{{ lroute('trips.index') }}" class="btn btn-line">{{ __('site.trips.filters.clear') }}</a>
                            <a href="{{ lroute('plan.create') }}" class="btn btn-dark">{{ __('site.trips.empty.plan') }}</a>
                        </x-empty-state>
                    @else
                        <div class="grid gap-6" :class="view === 'list' ? 'is-list grid-cols-1' : 'md:grid-cols-2 xl:grid-cols-3'">
                            @foreach ($trips as $trip)
                                <x-trip-card :trip="$trip" heading-level="h2" />
                            @endforeach
                        </div>
                        {{ $trips->links('partials.pagination') }}
                    @endif
                </div>
            </div>
        </form>
    </section>
@endsection

@extends('layouts.site', ['seo' => ['title' => __('site.activities.title'), 'description' => __('site.activities.intro')]])

@section('content')
    <x-banner :title="__('site.activities.title')" :text="__('site.activities.intro')" :crumbs="[__('site.activities.title') => null]" scene="balloon" />

    <section class="py-10 md:py-14">
        <form method="GET" action="{{ lroute('activities.index') }}" class="wrap" x-data @change="$el.requestSubmit()">
            <div class="mb-8 space-y-5 border-b border-line pb-6">
                <fieldset>
                    <legend class="sr-only">{{ __('site.trips.filters.category') }}</legend>
                    <div class="relative -mx-5 flex gap-2 overflow-x-auto px-5 pb-1 md:mx-0 md:flex-wrap md:px-0">
                        <label><input type="radio" name="category" value="" class="sr-only" @checked($filters['category'] === '')><span class="pill">{{ __('site.common.all') }}</span></label>
                        @foreach ($categories as $c)
                            <label><input type="radio" name="category" value="{{ $c->slug }}" class="sr-only" @checked($filters['category'] === $c->slug)><span class="pill">{{ $c->name }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="a-dest" class="sr-only">{{ __('site.trips.filters.destination') }}</label>
                    <select id="a-dest" name="destination" class="form-control w-auto min-w-[200px]">
                        <option value="">{{ __('site.home.anywhere') }}</option>
                        @foreach ($destinations as $d)
                            <option value="{{ $d->slug }}" @selected($filters['destination'] === $d->slug)>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    <label for="a-sort" class="sr-only">{{ __('site.trips.sort.label') }}</label>
                    <select id="a-sort" name="sort" class="form-control w-auto">
                        @foreach (\App\Queries\ActivityCatalogQuery::SORTS as $sort)
                            <option value="{{ $sort }}" @selected($filters['sort'] === $sort)>{{ __('site.trips.sort.'.$sort) }}</option>
                        @endforeach
                    </select>
                    <noscript><button class="btn btn-dark min-h-12">{{ __('site.trips.filters.apply') }}</button></noscript>
                    <p class="ms-auto text-sm text-muted" role="status">{{ trans_choice('site.activities.count', $activities->total(), ['count' => $activities->total()]) }}</p>
                </div>
            </div>
        </form>

        <div class="wrap">
            @if ($activities->isEmpty())
                <x-empty-state :title="__('site.activities.empty.title')" :text="__('site.activities.empty.text')">
                    <a href="{{ lroute('activities.index') }}" class="btn btn-line">{{ __('site.trips.filters.clear') }}</a>
                </x-empty-state>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($activities as $activity)
                        <x-activity-card :activity="$activity" variant="card" heading-level="h2" />
                    @endforeach
                </div>
                {{ $activities->links('partials.pagination') }}
            @endif
        </div>
    </section>
@endsection

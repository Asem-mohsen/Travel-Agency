@extends('layouts.site', ['seo' => [
    'title' => $destination->meta_title ?: $destination->name,
    'description' => $destination->meta_description ?: $destination->summary,
    'image' => $destination->imageUrl('cover', 'large'),
]])

@section('content')
    <x-banner :title="$destination->name" :text="$destination->summary" :model="$destination" :scene="\App\Support\Scene::for($destination)"
              :crumbs="[__('site.destinations.title') => lroute('trips.index'), $destination->name => null]">
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ lroute('trips.index', ['destination' => $destination->slug]) }}" class="btn btn-gold">{{ __('site.destinations.see_trips') }}</a>
            <a href="{{ lroute('plan.create', ['destination' => $destination->slug]) }}" class="btn btn-ghost">{{ __('site.destinations.plan_here') }}</a>
        </div>
    </x-banner>

    @if ($destination->description)
        <section class="wrap py-14 md:py-20">
            <div class="max-w-3xl text-[18px] leading-relaxed whitespace-pre-line">{{ $destination->description }}</div>
        </section>
    @endif

    <section class="bg-sand py-14 md:py-20">
        <div class="wrap">
            <x-section-heading :title="__('site.destinations.trips_in', ['name' => $destination->name])" />
            @if ($trips->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($trips as $trip)
                        <x-trip-card :trip="$trip" />
                    @endforeach
                </div>
            @else
                <x-empty-state :title="__('site.destinations.no_trips')" :text="__('site.trips.empty.text')">
                    <a href="{{ lroute('plan.create', ['destination' => $destination->slug]) }}" class="btn btn-dark">{{ __('site.trips.empty.plan') }}</a>
                </x-empty-state>
            @endif
        </div>
    </section>

    @if ($activities->isNotEmpty())
        <section class="wrap py-14 md:py-20">
            <x-section-heading :title="__('site.destinations.activities_in', ['name' => $destination->name])" />
            <div class="rail">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" class="shrink-0 basis-[72%] sm:basis-[280px]" />
                @endforeach
            </div>
        </section>
    @endif

    @if ($others->isNotEmpty())
        <section class="wrap pb-20">
            <x-section-heading :title="__('site.destinations.more')" />
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($others as $other)
                    <x-destination-card :destination="$other" />
                @endforeach
            </div>
        </section>
    @endif
@endsection

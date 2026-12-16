@extends('layouts.site')

@php
    $s = fn (string $key) => $sections->get($key);
@endphp

@section('content')
    {{-- Hero --}}
    @if ($hero = $s('hero'))
        <section class="relative flex min-h-[700px] items-end overflow-hidden bg-[#2b1c14] pt-[120px] pb-7 text-white md:min-h-[860px] md:items-center md:pb-16">
            <div class="absolute inset-0">
                <x-picture :model="$hero" collection="image" scene="giza" alt="" sizes="100vw" eager />
            </div>
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(14,10,6,.72)_0%,rgba(14,10,6,.35)_55%,rgba(14,10,6,.05)_100%),linear-gradient(0deg,rgba(14,10,6,.65),rgba(14,10,6,0)_45%)] rtl:bg-[linear-gradient(270deg,rgba(14,10,6,.72)_0%,rgba(14,10,6,.35)_55%,rgba(14,10,6,.05)_100%),linear-gradient(0deg,rgba(14,10,6,.65),rgba(14,10,6,0)_45%)]"></div>
            <div class="wrap relative">
                @if ($hero->eyebrow)
                    <p class="eyebrow !text-[#e9c987]">{{ $hero->eyebrow }}</p>
                @endif
                <h1 class="display max-w-[820px] text-[46px] text-white md:text-[68px] xl:text-[92px]">{{ $hero->title }}</h1>
                @if ($hero->subtitle)
                    <p class="mt-6 mb-9 max-w-[580px] text-base text-white/90 md:text-[19px]">{{ $hero->subtitle }}</p>
                @endif
                <div class="flex flex-wrap gap-3">
                    <a href="{{ \App\Support\Locale::path($hero->cta_url ?: '/trips') }}" class="btn btn-gold flex-1 sm:flex-none">{{ $hero->cta_label ?: __('site.home.explore') }}</a>
                    <a href="{{ lroute('plan.create') }}" class="btn btn-ghost flex-1 sm:flex-none">{{ __('site.nav.plan') }}</a>
                </div>

                {{-- Quick search: a plain GET form to the trips list, so it works without JavaScript. --}}
                <form method="GET" action="{{ lroute('trips.index') }}" role="search" aria-label="{{ __('site.home.search_label') }}"
                      class="mt-10 grid max-w-[1040px] grid-cols-2 items-center gap-0 rounded-[20px] bg-paper p-2 text-body shadow-[0_30px_60px_-20px_rgba(0,0,0,.45)] md:mt-14 lg:grid-cols-[1.2fr_1fr_1fr_auto] lg:rounded-full lg:ps-3">
                    <div class="flex min-w-0 flex-col gap-1 border-b border-line px-3 py-2.5 lg:border-e lg:border-b-0 lg:px-5">
                        <label for="s-dest" class="text-[11px] font-medium tracking-[0.14em] text-muted uppercase">{{ __('site.home.search_destination') }}</label>
                        <select id="s-dest" name="destination" class="min-h-[30px] w-full border-0 bg-transparent p-0 text-[15px] font-normal focus:ring-0">
                            <option value="">{{ __('site.home.anywhere') }}</option>
                            @foreach ($site->destinations() as $d)
                                <option value="{{ $d->slug }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex min-w-0 flex-col gap-1 border-b border-line px-3 py-2.5 lg:border-e lg:border-b-0 lg:px-5">
                        <label for="s-type" class="text-[11px] font-medium tracking-[0.14em] text-muted uppercase">{{ __('site.home.search_type') }}</label>
                        <select id="s-type" name="category[]" class="min-h-[30px] w-full border-0 bg-transparent p-0 text-[15px] font-normal focus:ring-0">
                            <option value="">{{ __('site.home.all_experiences') }}</option>
                            @foreach ($searchCategories as $c)
                                <option value="{{ $c->slug }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 flex min-w-0 flex-col gap-1 border-b border-line px-3 py-2.5 lg:col-span-1 lg:border-b-0 lg:px-5">
                        <label for="s-duration" class="text-[11px] font-medium tracking-[0.14em] text-muted uppercase">{{ __('site.trips.filters.duration') }}</label>
                        <select id="s-duration" name="duration" class="min-h-[30px] w-full border-0 bg-transparent p-0 text-[15px] font-normal focus:ring-0">
                            <option value="">{{ __('site.trips.filters.any_length') }}</option>
                            @foreach (array_keys(\App\Queries\TripCatalogQuery::DURATIONS) as $key)
                                <option value="{{ $key }}">{{ __('site.trips.durations.'.$key) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-dark col-span-2 m-1 mt-2 min-h-14 px-8 lg:col-span-1 lg:m-0">
                        <x-glyph name="search" size="18" /> {{ __('site.home.search_button') }}
                    </button>
                </form>
            </div>
        </section>
    @endif

    @foreach ($sections->toBase()->except('hero') as $key => $section)
        @includeIf('site.home.'.str_replace('_', '-', $key), ['section' => $section])
    @endforeach
@endsection

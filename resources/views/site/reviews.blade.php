@extends('layouts.site', ['seo' => ['title' => __('site.reviews.title'), 'description' => __('site.reviews.intro')]])

@php $rb = $errors->getBag('review'); @endphp

@section('content')
    <x-page-hero :title="__('site.reviews.title')" :subtitle="__('site.reviews.intro')" :crumbs="[__('site.reviews.title') => null]">
        @if ($stats['count'])
            <div class="mt-8 flex flex-wrap items-center gap-8">
                <div>
                    <span class="display text-[64px] leading-none">{{ number_format($stats['avg'], 1) }}</span>
                    <span class="ms-1 text-muted">/ 5</span>
                    <p class="text-sm text-muted">{{ trans_choice('site.reviews.count', $stats['count'], ['count' => $stats['count']]) }}</p>
                </div>
                <ul class="w-full max-w-xs space-y-1.5" aria-label="{{ __('site.reviews.breakdown') }}">
                    @for ($star = 5; $star >= 1; $star--)
                        @php $n = (int) ($breakdown[$star] ?? 0); @endphp
                        <li class="flex items-center gap-3 text-sm">
                            <span class="w-8">{{ $star }} ★</span>
                            <span class="h-1.5 flex-1 rounded bg-line"><span class="block h-1.5 rounded bg-gold" style="width: {{ $stats['count'] ? round($n / $stats['count'] * 100) : 0 }}%"></span></span>
                            <span class="w-8 text-end text-muted">{{ $n }}</span>
                        </li>
                    @endfor
                </ul>
            </div>
        @endif
    </x-page-hero>

    <section class="wrap py-12 md:py-16">
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <nav class="flex flex-wrap gap-2" aria-label="{{ __('site.reviews.filter') }}">
                <a href="{{ lroute('reviews.index') }}" class="pill no-underline {{ $rating ? '' : 'is-active' }}" @unless ($rating) aria-current="page" @endunless>{{ __('site.common.all') }}</a>
                @for ($star = 5; $star >= 1; $star--)
                    <a href="{{ lroute('reviews.index', ['rating' => $star]) }}" class="pill no-underline {{ $rating === $star ? 'is-active' : '' }}" @if ($rating === $star) aria-current="page" @endif>{{ $star }} ★</a>
                @endfor
            </nav>
            <a href="#write" class="btn btn-dark">{{ __('site.reviews.write') }}</a>
        </div>

        @if ($reviews->isEmpty())
            <x-empty-state :title="__('site.reviews.empty')" icon="star" />
        @else
            <div class="columns-1 gap-6 md:columns-2 lg:columns-3 [&>*]:mb-6 [&>*]:break-inside-avoid">
                @foreach ($reviews as $review)
                    <x-review-card :review="$review" />
                @endforeach
            </div>
            {{ $reviews->links('partials.pagination') }}
        @endif
    </section>

    <section id="write" class="scroll-mt-24 bg-sand py-14 md:py-20">
        <div class="wrap max-w-3xl">
            <h2 class="display mb-2 text-[38px]">{{ __('site.reviews.write') }}</h2>
            <p class="mb-8 text-muted">{{ __('site.reviews.write_intro') }}</p>

            @if (session('review'))
                <div class="alert-success" role="status" tabindex="-1" x-data x-init="$el.focus()">{{ __('site.reviews.thanks') }}</div>
            @else
                @if ($rb->any())
                    <div class="alert-error mb-6" role="alert">{{ __('site.forms.fix_errors') }}</div>
                @endif
                <form method="POST" action="{{ lroute('reviews.store') }}" novalidate class="space-y-5" x-data="{ ...sendingForm(), rating: {{ (int) old('rating', 0) }} }" @submit="submit">
                    @csrf
                    <x-honeypot />
                    <fieldset>
                        <legend class="form-label">{{ __('site.fields.rating') }} <span class="text-danger" aria-hidden="true">*</span></legend>
                        <div class="flex gap-1" @mouseleave="$el.dataset.hover = ''">
                            @for ($star = 1; $star <= 5; $star++)
                                <label class="cursor-pointer p-1">
                                    <input type="radio" name="rating" value="{{ $star }}" class="peer sr-only" required x-model.number="rating" @checked(old('rating') == $star)>
                                    <span class="sr-only">{{ __('site.reviews.stars', ['count' => $star]) }}</span>
                                    <x-glyph name="star" size="32" class="rounded text-line-strong transition peer-focus-visible:ring-2 peer-focus-visible:ring-gold" x-bind:class="rating >= {{ $star }} && '!text-gold'" />
                                </label>
                            @endfor
                        </div>
                        @if ($rb->has('rating'))<p class="form-error">{{ $rb->first('rating') }}</p>@endif
                    </fieldset>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="customer_name" :label="__('site.fields.name')" required bag="review" autocomplete="name" maxlength="120" />
                        <x-field name="email" type="email" :label="__('site.fields.email')" required bag="review" autocomplete="email" :hint="__('site.reviews.email_hint')" />
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="country" :label="__('site.fields.country')" bag="review" autocomplete="country-name" maxlength="80" />
                        <x-field name="travelled_on" type="month" :label="__('site.fields.travelled_on')" bag="review" :max="now()->format('Y-m')" />
                    </div>
                    <x-field name="trip_id" :label="__('site.fields.which_trip')" bag="review">
                        <select id="f-trip_id" name="trip_id" class="form-control">
                            <option value="">{{ __('site.reviews.general') }}</option>
                            <optgroup label="{{ __('site.nav.trips') }}">
                                @foreach ($trips as $t)
                                    <option value="{{ $t->id }}" @selected(old('trip_id') == $t->id)>{{ $t->title }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </x-field>
                    <x-field name="title" :label="__('site.fields.review_title')" bag="review" maxlength="120" />
                    <x-field name="body" :label="__('site.fields.review_body')" required bag="review">
                        <textarea id="f-body" name="body" rows="6" minlength="30" maxlength="3000" required class="form-control">{{ old('body') }}</textarea>
                    </x-field>
                    <label class="flex items-start gap-3 text-sm">
                        <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 accent-[#17140f]" @checked(old('privacy'))>
                        <span>{{ __('site.reviews.consent') }}</span>
                    </label>
                    @if ($rb->has('privacy'))<p class="form-error">{{ $rb->first('privacy') }}</p>@endif
                    <button class="btn btn-gold" :disabled="sending">
                        <span x-show="!sending">{{ __('site.reviews.submit') }}</span>
                        <span x-show="sending" x-cloak>{{ __('site.forms.sending') }}</span>
                    </button>
                </form>
            @endif
        </div>
    </section>
@endsection

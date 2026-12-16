@props(['trip', 'headingLevel' => 'h3'])
{{-- Inside a parent with .is-list the card turns horizontal from md up. --}}
@php
    $url = lroute('trips.show', $trip);
    $category = $trip->primaryCategory();
@endphp
<article {{ $attributes->class(['card group relative md:[.is-list_&]:flex-row']) }}>
    <a href="{{ $url }}" class="media aspect-[4/3] md:[.is-list_&]:aspect-auto md:[.is-list_&]:w-[42%] md:[.is-list_&]:shrink-0 md:[.is-list_&]:min-h-[240px]" tabindex="-1" aria-hidden="true">
        <x-picture :model="$trip" alt="" sizes="(min-width: 1024px) 400px, (min-width: 768px) 50vw, 100vw" />
        @if ($category)
            <span class="chip">{{ $category->name }}</span>
        @endif
        @if ($trip->discount_price)
            <span class="absolute end-4 top-4 rounded-full bg-gold px-3 py-1.5 text-xs font-medium text-ink">{{ __('site.trips.offer') }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-3 p-6">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
            <span class="inline-flex items-center gap-1.5"><x-glyph name="pin" size="16" /> {{ $trip->routeDestinations() }}</span>
            <span class="inline-flex items-center gap-1.5"><x-glyph name="clock" size="16" /> {{ trans_choice('site.trips.days', $trip->duration_days, ['count' => $trip->duration_days]) }}</span>
        </div>
        <{{ $headingLevel }} class="text-xl leading-snug font-medium">
            <a href="{{ $url }}" class="no-underline after:absolute after:inset-0 hover:text-nile-light">{{ $trip->title }}</a>
        </{{ $headingLevel }}>
        <p class="line-clamp-2 text-[15px] text-muted">{{ $trip->summary }}</p>
        <div class="mt-auto flex items-end justify-between gap-4 border-t border-line pt-4">
            <div>
                <span class="block text-xs text-muted">{{ __('site.trips.from') }}</span>
                <span class="text-xl font-medium text-body">{{ money($trip->effectivePrice(), $trip->currency) }}</span>
                @if ($trip->discount_price)
                    <s class="ms-1 text-sm text-muted">{{ money($trip->price, $trip->currency) }}</s>
                @endif
                <span class="block text-xs text-muted">{{ $trip->price_basis->getLabel() }}</span>
            </div>
            @if ($trip->reviews_count)
                <x-rating :value="$trip->rating_avg" :count="$trip->reviews_count" class="shrink-0" />
            @endif
        </div>
    </div>
</article>

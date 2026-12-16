@props(['activity', 'headingLevel' => 'h3', 'variant' => 'tall'])
@php $url = lroute('activities.show', $activity); @endphp
@if ($variant === 'tall')
    <article {{ $attributes->class(['group relative h-[340px] overflow-hidden rounded-[18px] text-white md:h-[380px]']) }}>
        <div class="media absolute inset-0">
            <x-picture :model="$activity" alt="" sizes="300px" />
        </div>
        <div class="shade"></div>
        <span class="chip">{{ $activity->category?->name }}</span>
        <div class="absolute inset-x-6 bottom-6">
            <{{ $headingLevel }} class="text-xl leading-snug font-medium">
                <a href="{{ $url }}" class="no-underline after:absolute after:inset-0">{{ $activity->title }}</a>
            </{{ $headingLevel }}>
            <p class="mt-2 flex flex-wrap gap-x-3 text-sm text-white/80">
                <span>{{ $activity->destination?->name }}</span>
                <span>{{ $activity->duration_label }}</span>
                <span class="font-medium text-white">{{ __('site.trips.from') }} {{ money($activity->effectivePrice(), $activity->currency) }}</span>
            </p>
        </div>
    </article>
@else
    <article {{ $attributes->class(['card group relative']) }}>
        <div class="media aspect-[4/3]">
            <x-picture :model="$activity" alt="" sizes="(min-width: 1024px) 400px, 100vw" />
            <span class="chip">{{ $activity->category?->name }}</span>
        </div>
        <div class="flex flex-1 flex-col gap-3 p-6">
            <div class="flex flex-wrap gap-x-4 text-sm text-muted">
                <span class="inline-flex items-center gap-1.5"><x-glyph name="pin" size="16" /> {{ $activity->destination?->name }}</span>
                <span class="inline-flex items-center gap-1.5"><x-glyph name="clock" size="16" /> {{ $activity->duration_label }}</span>
            </div>
            <{{ $headingLevel }} class="text-xl leading-snug font-medium">
                <a href="{{ $url }}" class="no-underline after:absolute after:inset-0 hover:text-nile-light">{{ $activity->title }}</a>
            </{{ $headingLevel }}>
            <p class="line-clamp-2 text-[15px] text-muted">{{ $activity->summary }}</p>
            <div class="mt-auto flex items-center justify-between border-t border-line pt-4">
                <span class="text-lg font-medium">{{ money($activity->effectivePrice(), $activity->currency) }} <span class="text-xs font-normal text-muted">{{ __('site.activities.per_person') }}</span></span>
                @if ($activity->reviews_count)
                    <x-rating :value="$activity->rating_avg" :count="$activity->reviews_count" />
                @endif
            </div>
        </div>
    </article>
@endif

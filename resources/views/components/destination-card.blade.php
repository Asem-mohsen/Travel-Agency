@props(['destination', 'size' => 'normal'])
<a href="{{ lroute('destinations.show', $destination) }}" {{ $attributes->class(['group relative block min-h-[260px] overflow-hidden rounded-[18px] text-white no-underline']) }}>
    <div class="media absolute inset-0">
        <x-picture :model="$destination" alt="" :sizes="$size === 'big' ? '(min-width: 1024px) 50vw, 100vw' : '(min-width: 1024px) 25vw, 80vw'" />
    </div>
    <div class="shade"></div>
    <div class="absolute inset-x-6 bottom-6">
        <h3 class="display {{ $size === 'big' ? 'text-[44px]' : 'text-[30px]' }}">{{ $destination->name }}</h3>
        @if ($size === 'big' && $destination->summary)
            <p class="mt-2 max-w-md text-[15px] text-white/85">{{ $destination->summary }}</p>
        @endif
        @isset($destination->trips_count)
            <p class="mt-1 text-sm text-white/80">{{ trans_choice('site.destinations.trips_count', $destination->trips_count, ['count' => $destination->trips_count]) }}</p>
        @endisset
    </div>
</a>

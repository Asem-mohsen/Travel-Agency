@props(['value', 'count' => null, 'light' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap text-sm']) }}>
    <x-glyph name="star" size="16" class="text-gold" />
    <span class="font-medium {{ $light ? 'text-white' : 'text-body' }}">{{ number_format((float) $value, 1) }}</span>
    @if ($count)
        <span class="{{ $light ? 'text-white/70' : 'text-muted' }}">({{ trans_choice('site.reviews.count', $count, ['count' => number_format($count)]) }})</span>
    @endif
</span>

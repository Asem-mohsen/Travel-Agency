@props(['eyebrow' => null, 'title', 'subtitle' => null, 'link' => null, 'linkLabel' => null, 'as' => 'h2'])
<div {{ $attributes->merge(['class' => 'mb-10 flex flex-wrap items-end justify-between gap-6']) }}>
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <{{ $as }} class="section-title">{{ $title }}</{{ $as }}>
        @if ($subtitle)
            <p class="mt-4 text-[17px] text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($link && $linkLabel)
        <a href="{{ $link }}" class="link-underline inline-flex items-center gap-2">{{ $linkLabel }} <x-glyph name="arrow" size="16" /></a>
    @endif
</div>

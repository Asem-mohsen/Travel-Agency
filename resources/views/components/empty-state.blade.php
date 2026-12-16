@props(['title', 'text' => null, 'icon' => 'compass'])
<div {{ $attributes->class(['flex flex-col items-center rounded-[18px] border border-dashed border-line-strong bg-white px-6 py-16 text-center']) }}>
    <span class="mb-4 grid size-14 place-items-center rounded-full bg-sand text-gold-text"><x-glyph :name="$icon" size="26" /></span>
    <h2 class="text-xl font-medium">{{ $title }}</h2>
    @if ($text)
        <p class="mt-2 max-w-md text-muted">{{ $text }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $slot }}</div>
    @endif
</div>

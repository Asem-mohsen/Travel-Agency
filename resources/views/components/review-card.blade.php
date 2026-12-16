@props(['review'])
<figure {{ $attributes->class(['flex flex-col gap-4 rounded-[18px] border border-line bg-white p-6 md:p-8']) }}>
    <div class="flex gap-0.5 text-gold" aria-label="{{ __('site.reviews.stars', ['count' => $review->rating]) }}" role="img">
        @for ($i = 1; $i <= 5; $i++)
            <x-glyph name="star" size="18" @class(['opacity-25' => $i > $review->rating]) />
        @endfor
    </div>
    <blockquote class="text-[16px] leading-relaxed text-body" lang="{{ $review->locale }}" dir="{{ \App\Support\Locale::isRtl($review->locale) ? 'rtl' : 'ltr' }}">
        @if ($review->title)
            <p class="mb-2 font-medium">{{ $review->title }}</p>
        @endif
        <p>“{{ $review->body }}”</p>
    </blockquote>
    <figcaption class="mt-auto flex items-center gap-3 border-t border-line pt-4">
        @if ($photo = $review->getFirstMediaUrl('photo', 'avatar'))
            <img src="{{ $photo }}" alt="" class="size-11 rounded-full object-cover" loading="lazy">
        @else
            <span class="grid size-11 place-items-center rounded-full bg-sand text-sm font-medium text-gold-text" aria-hidden="true">{{ $review->initials() }}</span>
        @endif
        <span class="text-sm">
            <span class="block font-medium text-body">{{ $review->customer_name }}</span>
            <span class="text-muted">{{ collect([$review->country, $review->subjectTitle()])->filter()->implode(' · ') }}</span>
        </span>
    </figcaption>
</figure>

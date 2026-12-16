@props(['model', 'collection' => 'cover', 'alt' => '', 'sizes' => '(min-width: 1024px) 33vw, 100vw', 'eager' => false, 'scene' => null])
{{-- Uploaded photo with WebP srcset, or the illustrated scene when there is none yet. Fills its positioned parent. --}}
@php
    $media = $model?->getFirstMedia($collection);
@endphp
@if ($media)
    @php
        $srcset = collect(['thumb' => 480, 'card' => 960, 'large' => 1920])
            ->filter(fn ($w, $c) => $media->hasGeneratedConversion($c))
            ->map(fn ($w, $c) => $media->getUrl($c).' '.$w.'w')->implode(', ');
    @endphp
    <img src="{{ $media->hasGeneratedConversion('card') ? $media->getUrl('card') : $media->getUrl() }}"
         @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
         alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if ($eager) fetchpriority="high" @endif
         {{ $attributes->merge(['class' => 'absolute inset-0 h-full w-full object-cover']) }}>
@else
    <x-scene :kind="$scene ?? \App\Support\Scene::for($model)" :label="$alt ?: null" {{ $attributes }} />
@endif

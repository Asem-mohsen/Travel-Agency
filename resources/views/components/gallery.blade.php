@props(['model', 'scenes' => []])
{{-- Main photo with thumbnails. Uses uploaded cover + gallery images, or illustrated scenes when there are none. --}}
@php
    $media = collect([$model->getFirstMedia('cover')])->filter()->merge($model->getMedia('gallery'))->values();
    $items = $media->isNotEmpty()
        ? $media->map(fn ($m) => ['media' => $m, 'caption' => $m->getCustomProperty('caption', '')])
        : collect($scenes ?: [\App\Support\Scene::for($model)])->map(fn ($kind) => ['scene' => $kind, 'caption' => '']);
@endphp
<div x-data="{ i: 0, n: {{ $items->count() }} }" {{ $attributes->class(['grid gap-3 md:grid-cols-[1fr_120px]']) }}>
    <div class="relative aspect-[4/3] overflow-hidden rounded-[18px] bg-sand md:aspect-[16/9]" @keydown.arrow-right="i = (i + 1) % n" @keydown.arrow-left="i = (i - 1 + n) % n">
        @foreach ($items as $index => $item)
            <div class="absolute inset-0" x-show="i === {{ $index }}" @if ($index > 0) x-cloak @endif x-transition.opacity>
                @if (isset($item['media']))
                    <img src="{{ $item['media']->getUrl('large') }}" srcset="{{ $item['media']->getUrl('card') }} 960w, {{ $item['media']->getUrl('large') }} 1920w" sizes="(min-width: 1024px) 66vw, 100vw"
                         alt="{{ $item['caption'] ?: $model->title }}" class="h-full w-full object-cover" @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif>
                @else
                    <x-scene :kind="$item['scene']" :label="$model->title" />
                @endif
            </div>
        @endforeach
        @if ($items->count() > 1)
            <span class="absolute end-4 bottom-4 rounded-full bg-ink/70 px-3 py-1 text-xs text-white" aria-live="polite"><span x-text="i + 1">1</span> / {{ $items->count() }}</span>
        @endif
    </div>
    @if ($items->count() > 1)
        <div class="flex gap-3 overflow-x-auto md:flex-col md:overflow-visible">
            @foreach ($items as $index => $item)
                <button type="button" class="relative aspect-[4/3] w-24 shrink-0 overflow-hidden rounded-xl ring-offset-2 md:w-full" :class="i === {{ $index }} ? 'ring-2 ring-gold' : 'opacity-75 hover:opacity-100'"
                        @click="i = {{ $index }}" :aria-pressed="(i === {{ $index }}).toString()" aria-label="{{ __('site.gallery.show', ['number' => $index + 1]) }}">
                    @if (isset($item['media']))
                        <img src="{{ $item['media']->getUrl('thumb') }}" alt="" class="h-full w-full object-cover" loading="lazy">
                    @else
                        <x-scene :kind="$item['scene']" />
                    @endif
                </button>
            @endforeach
        </div>
    @endif
</div>

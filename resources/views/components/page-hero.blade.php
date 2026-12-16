@props(['title', 'eyebrow' => null, 'subtitle' => null, 'crumbs' => []])
<section class="border-b border-line bg-sand/60 pt-10 pb-14 md:pt-14 md:pb-20">
    <div class="wrap">
        <x-breadcrumbs :items="$crumbs" class="mb-8" />
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 class="display max-w-4xl text-[44px] md:text-[64px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-5 max-w-2xl text-[17px] text-muted md:text-lg">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>

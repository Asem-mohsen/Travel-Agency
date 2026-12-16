@props(['title', 'text' => null, 'crumbs' => [], 'scene' => 'luxor', 'model' => null, 'collection' => 'cover'])
{{-- Photo banner used at the top of list pages. --}}
<section class="relative overflow-hidden bg-ink pt-12 pb-14 text-white md:pt-20 md:pb-24">
    <div class="absolute inset-0 opacity-90">
        <x-picture :model="$model" :collection="$collection" :scene="$scene" alt="" sizes="100vw" eager />
    </div>
    <div class="absolute inset-0 bg-[linear-gradient(0deg,rgba(14,10,6,.75),rgba(14,10,6,.25))]"></div>
    <div class="wrap relative">
        <x-breadcrumbs :items="$crumbs" light class="mb-6" />
        <h1 class="display max-w-3xl text-[44px] text-white md:text-[72px]">{{ $title }}</h1>
        @if ($text)
            <p class="mt-4 max-w-2xl text-[17px] text-white/85">{{ $text }}</p>
        @endif
        {{ $slot }}
    </div>
</section>

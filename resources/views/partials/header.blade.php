@php
    $links = [
        ['route' => 'home', 'key' => 'home', 'label' => __('site.nav.home')],
        ['route' => 'trips.index', 'key' => 'trips', 'label' => __('site.nav.trips')],
        ['route' => 'activities.index', 'key' => 'activities', 'label' => __('site.nav.activities')],
        ['route' => 'plan.create', 'key' => 'plan', 'label' => __('site.nav.plan')],
        ['route' => 'about', 'key' => 'about', 'label' => __('site.nav.about')],
        ['route' => 'reviews.index', 'key' => 'reviews', 'label' => __('site.nav.reviews')],
        ['route' => 'contact', 'key' => 'contact', 'label' => __('site.nav.contact')],
    ];
    $other = app()->getLocale() === 'ar' ? 'en' : 'ar';
@endphp
<header
    x-data="{ open: false, openedAt: 0, scrolled: false, show() { this.open = true; this.openedAt = Date.now() }, hide() { if (Date.now() - this.openedAt > 400) this.open = false } }"
    x-init="scrolled = window.scrollY > 24"
    @scroll.window.passive="scrolled = window.scrollY > 24"
    @keydown.escape.window="open = false"
    @class([
        'inset-x-0 top-0 z-50 transition-colors duration-300',
        'fixed' => $overHero,
        'sticky border-b border-line bg-paper/95 backdrop-blur' => ! $overHero,
    ])
    @if ($overHero) :class="scrolled ? 'bg-ink/90 backdrop-blur' : 'bg-transparent'" @endif
>
    <div class="wrap flex h-[76px] items-center justify-between gap-6">
        <a href="{{ lroute('home') }}" class="flex items-center gap-2.5 leading-none {{ $overHero ? 'text-white' : 'text-ink' }}" aria-label="{{ $site->name() }} – {{ __('site.nav.home') }}">
            @if ($site->logoUrl())
                <img src="{{ $site->logoUrl() }}" alt="{{ $site->name() }}" class="h-9 w-auto">
            @else
                <x-brand-mark size="40" />
                <span class="flex flex-col">
                    <span class="display text-[30px]">{{ $site->name() }}</span>
                    <span class="mt-1 hidden text-[10px] font-medium tracking-[0.32em] uppercase opacity-80 min-[400px]:block">{{ __('site.nav.tagline') }}</span>
                </span>
            @endif
        </a>

        <nav class="hidden items-center gap-5 lg:flex xl:gap-7" aria-label="{{ __('site.nav.main') }}">
            @foreach (array_slice($links, 1) as $link)
                <a href="{{ lroute($link['route']) }}"
                   @if (($active ?? null) === $link['key']) aria-current="page" @endif
                   @class([
                       'whitespace-nowrap text-[14px] font-normal no-underline transition-opacity hover:opacity-100 xl:text-[15px]',
                       'text-white' => $overHero,
                       'text-body' => ! $overHero,
                       'opacity-100 border-b border-gold pb-0.5' => ($active ?? null) === $link['key'],
                       'opacity-80' => ($active ?? null) !== $link['key'],
                   ])>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ \App\Support\Locale::switchUrl($other) }}" hreflang="{{ $other }}" lang="{{ $other }}"
               class="hidden min-h-11 items-center rounded-full px-3 text-sm font-medium sm:inline-flex {{ $overHero ? 'text-white' : 'text-body' }}">
                {{ $other === 'ar' ? 'عربي' : 'EN' }}
            </a>
            <a href="{{ lroute('trips.index') }}" class="btn btn-gold min-h-11 px-5 text-sm">
                <span class="hidden sm:inline">{{ __('site.nav.cta') }}</span>
                <span class="sm:hidden">{{ __('site.nav.cta_short') }}</span>
            </a>
            <button type="button" class="grid size-11 place-items-center rounded-full lg:hidden {{ $overHero ? 'text-white' : 'text-body' }}"
                    @click="show()" aria-controls="mobile-menu" :aria-expanded="open.toString()" aria-label="{{ __('site.nav.open_menu') }}">
                <x-glyph name="menu" size="26" />
            </button>
        </div>
    </div>

    {{-- Teleported to <body>: the header's backdrop blur would otherwise trap this fixed overlay inside the bar. --}}
    <template x-teleport="body">
        <div id="mobile-menu" x-cloak x-show="open" x-transition.opacity x-trap.noscroll.inert="open"
             class="fixed inset-0 z-[60] flex flex-col bg-ink text-paper lg:hidden" role="dialog" aria-modal="true" aria-label="{{ __('site.nav.menu') }}">
            <div class="wrap flex h-[76px] items-center justify-between">
                <span class="flex items-center gap-2.5">
                    @unless ($site->logoUrl())<x-brand-mark size="36" />@endunless
                    <span class="display text-[30px]">{{ $site->name() }}</span>
                </span>
                <button type="button" class="grid size-11 place-items-center rounded-full" @click="hide()" aria-label="{{ __('site.nav.close_menu') }}">
                    <x-glyph name="x" size="26" />
                </button>
            </div>
            <nav class="wrap flex flex-1 flex-col justify-center gap-1 pb-10" aria-label="{{ __('site.nav.main') }}">
                @foreach ($links as $link)
                    <a href="{{ lroute($link['route']) }}" class="display flex items-center justify-between border-b border-white/10 py-3.5 text-[34px] no-underline"
                       @if (($active ?? null) === $link['key']) aria-current="page" @endif>
                        {{ $link['label'] }}
                        <x-glyph name="arrow" size="22" class="text-gold" />
                    </a>
                @endforeach
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ \App\Support\Locale::switchUrl($other) }}" class="btn btn-ghost" hreflang="{{ $other }}" lang="{{ $other }}">{{ $other === 'ar' ? 'العربية' : 'English' }}</a>
                    <a href="{{ $site->contact->whatsappUrl() }}" class="btn btn-whatsapp" target="_blank" rel="noopener"><x-glyph name="whatsapp" /> WhatsApp</a>
                </div>
            </nav>
        </div>
    </template>
</header>

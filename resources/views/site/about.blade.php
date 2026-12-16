@extends('layouts.site', ['seo' => ['title' => $page->meta_title ?: $page->title, 'description' => $page->meta_description ?: $page->intro]])

@section('content')
    <x-banner :title="$page->title" :text="$page->intro" :model="$page" scene="felucca" :crumbs="[$page->title => null]" />

    <section class="wrap grid gap-12 py-14 md:py-20 lg:grid-cols-[1.3fr_1fr]">
        <div class="prose-site">{!! safe_html($page->body) !!}</div>
        <dl class="grid grid-cols-2 gap-px self-start overflow-hidden rounded-[18px] border border-[#e6dbc7] bg-[#e6dbc7]">
            @foreach (__('site.about.facts') as $fact)
                <div class="bg-paper p-6">
                    <dt class="text-sm text-muted">{{ $fact['label'] }}</dt>
                    <dd class="display mt-1 text-[40px]">{{ $fact['value'] }}</dd>
                </div>
            @endforeach
            @if ($reviewStats['count'] >= 5)
                <div class="col-span-2 bg-paper p-6">
                    <dt class="text-sm text-muted">{{ __('site.about.rating') }}</dt>
                    <dd class="mt-1"><x-rating :value="$reviewStats['avg']" :count="$reviewStats['count']" /></dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="bg-sand py-14 md:py-20">
        <div class="wrap">
            <x-section-heading :eyebrow="__('site.about.values_eyebrow')" :title="__('site.about.values_title')" />
            <div class="grid gap-px overflow-hidden rounded-[18px] border border-[#e6dbc7] bg-[#e6dbc7] md:grid-cols-3">
                @foreach (['local' => 'compass', 'guides' => 'globe', 'support' => 'chat'] as $key => $icon)
                    <div class="bg-paper p-8">
                        <span class="grid size-11 place-items-center rounded-full bg-sand text-gold-text"><x-glyph :name="$icon" /></span>
                        <h3 class="display mt-5 mb-2 text-[26px]">{{ __('site.why.'.$key.'.title') }}</h3>
                        <p class="text-[15px] text-[#5a5043]">{{ __('site.why.'.$key.'.text') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($team->isNotEmpty())
        <section class="wrap py-14 md:py-20">
            <x-section-heading :eyebrow="__('site.about.team_eyebrow')" :title="__('site.about.team_title')" />
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($team as $member)
                    <figure>
                        <div class="relative mb-4 aspect-[4/5] overflow-hidden rounded-[18px] bg-sand">
                            @if ($photo = $member->getFirstMedia('photo'))
                                <img src="{{ $photo->getUrl('card') }}" alt="{{ $member->name }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <span class="display absolute inset-0 grid place-items-center text-[64px] text-gold-text/60" aria-hidden="true">{{ mb_substr($member->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <figcaption>
                            <strong class="block text-lg font-medium">{{ $member->name }}</strong>
                            <span class="text-sm text-gold-text">{{ $member->role }}</span>
                            @if ($member->bio)
                                <p class="mt-2 text-[15px] text-muted">{{ $member->bio }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    <section class="wrap pb-20">
        <div class="flex flex-col items-start justify-between gap-6 rounded-[28px] bg-nile px-8 py-10 text-white md:flex-row md:items-center md:px-14">
            <h2 class="display text-[34px] md:text-[44px]">{{ __('site.about.cta') }}</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ lroute('plan.create') }}" class="btn btn-gold">{{ __('site.nav.plan') }}</a>
                <a href="{{ lroute('contact') }}" class="btn btn-ghost">{{ __('site.nav.contact') }}</a>
            </div>
        </div>
    </section>
@endsection

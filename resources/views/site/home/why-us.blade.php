<section class="section !pt-10">
    <div class="wrap">
        <x-section-heading :eyebrow="$section->eyebrow" :title="$section->title" :subtitle="$section->subtitle" />
        <div class="grid gap-px overflow-hidden rounded-[18px] border border-[#e6dbc7] bg-[#e6dbc7] md:grid-cols-2 lg:grid-cols-3">
            @foreach (['local' => 'compass', 'personal' => 'heart', 'selected' => 'sparkle', 'guides' => 'globe', 'flexible' => 'calendar', 'support' => 'chat'] as $key => $icon)
                <div class="bg-paper px-6 py-7 md:px-8 md:py-9">
                    <span class="grid size-11 place-items-center rounded-full bg-sand text-gold-text"><x-glyph :name="$icon" /></span>
                    <h3 class="display mt-5 mb-2 text-[26px]">{{ __('site.why.'.$key.'.title') }}</h3>
                    <p class="text-[15px] text-[#5a5043]">{{ __('site.why.'.$key.'.text') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="relative overflow-hidden bg-[#1c2b33] py-24 text-center text-white md:py-[140px]">
    <div class="absolute inset-0"><x-picture :model="$section" collection="image" scene="luxor" alt="" sizes="100vw" /></div>
    <div class="absolute inset-0 bg-[rgba(14,10,6,.55)]"></div>
    <div class="wrap relative">
        @if ($section->eyebrow)
            <p class="eyebrow !text-[#e9c987]">{{ $section->eyebrow }}</p>
        @endif
        <h2 class="display mx-auto max-w-[820px] text-[42px] text-white md:text-[72px]">{{ $section->title }}</h2>
        @if ($section->subtitle)
            <p class="mx-auto mt-5 max-w-xl text-[17px] text-white/85">{{ $section->subtitle }}</p>
        @endif
        <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ \App\Support\Locale::path($section->cta_url ?: '/trips') }}" class="btn btn-gold">{{ $section->cta_label ?: __('site.home.explore') }}</a>
            <a href="{{ $site->contact->whatsappUrl(__('site.whatsapp.prefill')) }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-glyph name="whatsapp" /> {{ __('site.whatsapp.chat') }}</a>
        </div>
    </div>
</section>

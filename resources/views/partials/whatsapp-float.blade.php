@php($demoCta = config('pharos.demo_cta.enabled'))
@php($wrErrors = $errors->getBag('websiteRequest'))
<div data-track-location="float" x-data="{ open: {{ ($wrErrors->any() || session('website_request')) ? 'true' : 'false' }} }" @keydown.escape.window="open = false">
    <div class="fixed end-5 z-40 {{ View::hasSection('mobilebar') ? 'bottom-24 lg:bottom-5' : 'bottom-5' }} flex items-center gap-3 print:hidden">
        @if ($demoCta)
            <button type="button" @click="open = true"
                    class="inline-flex h-11 items-center gap-2 rounded-full border border-[var(--color-gold)] bg-ink px-4 text-sm font-medium text-white shadow-[0_12px_30px_-10px_rgba(0,0,0,0.5)] transition hover:scale-105"
                    aria-haspopup="dialog" aria-label="{{ __('site.demo_cta.label') }}">
                <x-glyph name="sparkle" size="18" />
                <span class="sm:hidden">{{ __('site.demo_cta.short') }}</span>
                <span class="hidden sm:inline">{{ __('site.demo_cta.label') }}</span>
            </button>
        @endif
        <a href="{{ $site->contact->whatsappUrl($demoCta ? __('site.demo_cta.whatsapp') : __('site.whatsapp.prefill')) }}" target="_blank" rel="noopener"
           class="grid size-14 place-items-center rounded-full bg-[#1a7843] text-white shadow-[0_12px_30px_-10px_rgba(0,0,0,0.5)] transition hover:scale-105"
           aria-label="{{ __('site.whatsapp.label') }}">
            <x-glyph name="whatsapp" size="28" />
        </a>
    </div>

    @if ($demoCta)
        <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[60] grid place-items-center bg-ink/60 p-4 print:hidden" @click.self="open = false">
            <div x-show="open" x-trap.noscroll="open" role="dialog" aria-modal="true" aria-labelledby="wr-title"
                 class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-[22px] bg-white p-6 shadow-xl sm:p-8">
                <button type="button" @click="open = false" class="absolute end-4 top-4 grid size-10 place-items-center rounded-full text-muted hover:bg-sand" aria-label="{{ __('site.demo_cta.close') }}">
                    <x-glyph name="x" size="20" />
                </button>
                @if (session('website_request'))
                    <div role="status">
                        <h2 id="wr-title" class="display text-[30px] text-body">{{ __('site.demo_cta.done_title') }}</h2>
                        <p class="mt-2 text-body">{{ __('site.demo_cta.done_text') }}</p>
                        <button type="button" class="btn btn-dark mt-6" @click="open = false">{{ __('site.demo_cta.close') }}</button>
                    </div>
                @else
                    <h2 id="wr-title" class="display pe-10 text-[30px]">{{ __('site.demo_cta.title') }}</h2>
                    <p class="mt-2 mb-6 text-[15px] text-muted">{{ __('site.demo_cta.intro') }}</p>
                    @if ($wrErrors->has('form'))
                        <div class="alert-error mb-5" role="alert">{{ $wrErrors->first('form') }}</div>
                    @endif
                    <form method="POST" action="{{ lroute('website-request.store') }}" class="space-y-4" x-data="sendingForm" @submit="submit">
                        @csrf
                        <x-honeypot />
                        <x-field name="name" id="wr-name" bag="websiteRequest" :label="__('site.fields.name')" required autocomplete="name" maxlength="120" />
                        <x-field name="email" id="wr-email" type="email" bag="websiteRequest" :label="__('site.fields.email')" required autocomplete="email" />
                        <x-field name="phone" id="wr-phone" type="tel" bag="websiteRequest" :label="__('site.fields.phone_optional')" autocomplete="tel" maxlength="40" />
                        <x-field name="message" id="wr-message" bag="websiteRequest" :label="__('site.demo_cta.message')">
                            <textarea id="wr-message" name="message" rows="4" maxlength="3000" class="form-control">{{ $wrErrors->any() ? old('message') : '' }}</textarea>
                        </x-field>
                        <button class="btn btn-gold w-full" :disabled="sending">
                            <span x-show="!sending">{{ __('site.demo_cta.submit') }}</span>
                            <span x-show="sending" x-cloak>{{ __('site.forms.sending') }}</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>

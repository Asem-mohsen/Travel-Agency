@extends('layouts.site', ['seo' => ['title' => __('site.contact.title'), 'description' => __('site.contact.intro')]])

@section('content')
    <x-page-hero :title="__('site.contact.title')" :subtitle="__('site.contact.intro')" :eyebrow="__('site.contact.eyebrow')" :crumbs="[__('site.contact.title') => null]" />

    <section class="wrap grid gap-12 py-12 md:py-16 lg:grid-cols-[1fr_420px]">
        <div id="form" class="scroll-mt-28">
            @if ($done = session('contact'))
                <div class="alert-success" role="status" tabindex="-1" x-data x-init="$el.focus()">
                    <h2 class="display text-[30px] text-body">{{ __('site.contact.done.title') }}</h2>
                    <p class="mt-2 text-body">{{ __('site.contact.done.text') }}</p>
                    <p class="mt-3 text-sm text-body">{{ __('site.contact.done.reference') }} <strong dir="ltr">{{ $done['reference'] }}</strong></p>
                </div>
            @else
                <h2 class="display mb-6 text-[34px]">{{ __('site.contact.form_title') }}</h2>
                @if ($errors->any())
                    <div class="alert-error mb-6" role="alert">{{ __('site.forms.fix_errors') }}</div>
                @endif
                <form method="POST" action="{{ lroute('contact.store') }}" novalidate class="space-y-5" x-data="sendingForm" @submit="submit">
                    @csrf
                    <x-honeypot />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="name" :label="__('site.fields.name')" required autocomplete="name" maxlength="120" />
                        <x-field name="email" type="email" :label="__('site.fields.email')" required autocomplete="email" />
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="phone" type="tel" :label="__('site.fields.phone_optional')" autocomplete="tel" placeholder="+44 7700 900123" />
                        <x-field name="topic" :label="__('site.fields.topic')">
                            <select id="f-topic" name="topic" class="form-control">
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic }}" @selected(old('topic', 'trip') === $topic)>{{ __('site.contact.topics.'.$topic) }}</option>
                                @endforeach
                            </select>
                        </x-field>
                    </div>
                    <x-field name="message" :label="__('site.fields.message')" required>
                        <textarea id="f-message" name="message" rows="6" minlength="20" maxlength="5000" required class="form-control" @error('message') aria-invalid="true" aria-describedby="f-message-error" @enderror>{{ old('message') }}</textarea>
                    </x-field>
                    <label class="flex items-start gap-3 text-sm">
                        <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 accent-[#17140f]" @checked(old('privacy'))>
                        <span>{!! __('site.forms.privacy', ['link' => '<a href="'.lroute('privacy').'" class="link-underline" target="_blank">'.e(__('site.footer.privacy')).'</a>']) !!}</span>
                    </label>
                    @error('privacy')<p class="form-error">{{ $message }}</p>@enderror
                    <button class="btn btn-gold" :disabled="sending">
                        <span x-show="!sending">{{ __('site.contact.submit') }}</span>
                        <span x-show="sending" x-cloak>{{ __('site.forms.sending') }}</span>
                    </button>
                </form>
            @endif
        </div>

        <aside class="space-y-5">
            <div class="rounded-[22px] bg-nile p-7 text-[#f3eee4]">
                <h2 class="display mb-2 text-[26px] text-white">{{ __('site.contact.fastest') }}</h2>
                <p class="mb-5 text-[15px] text-[#f3eee4]/80">{{ __('site.contact.fastest_text') }}</p>
                <a href="{{ $site->contact->whatsappUrl(__('site.whatsapp.prefill')) }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full"><x-glyph name="whatsapp" /> {{ __('site.whatsapp.chat') }}</a>
            </div>
            <dl class="divide-y divide-line rounded-[22px] border border-line bg-white px-7">
                <div class="flex gap-4 py-5"><x-glyph name="phone" class="mt-1 text-gold-text" /><div><dt class="text-sm text-muted">{{ __('site.fields.phone') }}</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $site->contact->phone) }}" dir="ltr" class="font-medium">{{ $site->contact->phone }}</a></dd></div></div>
                <div class="flex gap-4 py-5"><x-glyph name="mail" class="mt-1 text-gold-text" /><div><dt class="text-sm text-muted">{{ __('site.fields.email') }}</dt><dd><a href="mailto:{{ $site->contact->email }}" class="font-medium">{{ $site->contact->email }}</a></dd></div></div>
                @if ($site->contact->address())
                    <div class="flex gap-4 py-5"><x-glyph name="pin" class="mt-1 text-gold-text" /><div><dt class="text-sm text-muted">{{ __('site.contact.office') }}</dt><dd>{{ $site->contact->address() }}</dd></div></div>
                @endif
                @if ($site->contact->officeHours())
                    <div class="flex gap-4 py-5"><x-glyph name="clock" class="mt-1 text-gold-text" /><div><dt class="text-sm text-muted">{{ __('site.contact.hours') }}</dt><dd class="whitespace-pre-line">{{ $site->contact->officeHours() }}</dd></div></div>
                @endif
            </dl>
            @if ($site->contact->map_embed_url && str_starts_with($site->contact->map_embed_url, 'https://www.google.com/maps/embed'))
                <div x-data="{ show: false }" class="relative aspect-[4/3] overflow-hidden rounded-[22px] bg-sand">
                    <template x-if="show"><iframe src="{{ $site->contact->map_embed_url }}" class="absolute inset-0 h-full w-full" loading="lazy" referrerpolicy="no-referrer" title="{{ __('site.contact.map_title') }}"></iframe></template>
                    <div x-show="!show" class="absolute inset-0 grid place-items-center"><button type="button" class="btn btn-line bg-white" @click="show = true"><x-glyph name="pin" size="18" /> {{ __('site.trips.show_map') }}</button></div>
                </div>
            @endif
        </aside>
    </section>
@endsection

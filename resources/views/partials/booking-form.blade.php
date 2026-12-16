{{--
    Booking request for a trip or an activity. No payment is taken: staff confirm availability first.
    Expects $bookable, $action and optional $departures (bookable TripDeparture collection).
--}}
@php
    $errorsBag = $errors->getBag('booking');
    $departures = $departures ?? collect();
    $perGroup = $bookable instanceof \App\Models\Trip && $bookable->price_basis === \App\Enums\PriceBasis::PerGroup;
    $unit = $bookable->effectivePrice();
    $prices = $departures->mapWithKeys(fn ($d) => [$d->id => (float) ($d->price_override ?? $unit)]);
    $maxGroup = $bookable->max_group_size ?? 30;
@endphp
<div id="book" class="scroll-mt-28 rounded-[22px] border border-line bg-white p-6 shadow-[0_30px_60px_-36px_rgba(40,28,10,.35)] md:p-7">
    @if ($done = session('booking'))
        <div role="status" class="text-center" x-data x-init="$el.scrollIntoView({ block: 'center' })">
            <span class="mx-auto mb-4 grid size-14 place-items-center rounded-full bg-success/10 text-success"><x-glyph name="check" size="28" /></span>
            <h2 class="display text-[32px]">{{ __('site.booking.done.title') }}</h2>
            <p class="mt-3 text-muted">{{ __('site.booking.done.text') }}</p>
            <p class="mt-4 rounded-xl bg-sand px-4 py-3 text-sm">{!! __('site.booking.done.reference', ['reference' => '<strong class="font-medium text-body" dir="ltr">'.e($done['reference']).'</strong>', 'email' => e($done['email'])]) !!}</p>
            <a href="{{ $site->contact->whatsappUrl(__('site.booking.whatsapp_message', ['title' => $bookable->title, 'reference' => $done['reference']])) }}" target="_blank" rel="noopener" class="btn btn-whatsapp mt-5 w-full"><x-glyph name="whatsapp" /> {{ __('site.booking.whatsapp') }}</a>
        </div>
    @else
        <div class="mb-1 flex items-baseline gap-2">
            <span class="text-sm text-muted">{{ __('site.trips.from') }}</span>
            <span class="display text-[38px]">{{ money($unit, $bookable->currency) }}</span>
            <span class="text-sm text-muted">{{ $perGroup ? __('site.booking.per_group') : __('site.booking.per_person') }}</span>
        </div>
        @if ($bookable->discount_price)
            <p class="text-sm text-muted"><s>{{ money($bookable->price, $bookable->currency) }}</s> · {{ __('site.trips.offer') }}</p>
        @endif
        <p class="mt-2 mb-6 flex items-center gap-2 text-sm text-success"><x-glyph name="shield" size="18" /> {{ __('site.booking.no_payment') }}</p>

        @if ($errorsBag->any())
            <div class="alert-error mb-5" role="alert" tabindex="-1" x-data x-init="$el.focus(); $el.scrollIntoView({ block: 'center' })">{{ __('site.forms.fix_errors') }}</div>
        @endif

        <form method="POST" action="{{ $action }}" novalidate class="space-y-4"
              x-data="{ ...sendingForm(), adults: {{ (int) old('adults', 2) }}, children: {{ (int) old('children', 0) }}, departure: '{{ old('trip_departure_id', '') }}', prices: @js($prices), unit: {{ $unit }}, perGroup: @js($perGroup),
                  get total() { const p = this.departure && this.prices[this.departure] !== undefined ? this.prices[this.departure] : this.unit; return this.perGroup ? p : p * (this.adults + this.children) } }"
              @submit="submit" @booking-date.window="departure = String($event.detail); $nextTick(() => $refs.departure?.focus())">
            @csrf
            <x-honeypot />

            <x-field name="customer_name" :label="__('site.fields.name')" required bag="booking" autocomplete="name" maxlength="120" />
            <x-field name="email" type="email" :label="__('site.fields.email')" required bag="booking" autocomplete="email" inputmode="email" />
            <x-field name="phone" type="tel" :label="__('site.fields.phone')" required bag="booking" autocomplete="tel" placeholder="+44 7700 900123" :hint="__('site.fields.phone_hint')" />

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span id="b-adults" class="form-label">{{ __('site.fields.adults') }}</span>
                    <div class="stepper" role="group" aria-labelledby="b-adults">
                        <button type="button" @click="adults > 1 && adults--" :disabled="adults <= 1" aria-label="{{ __('site.fields.fewer_adults') }}"><x-glyph name="minus" size="18" /></button>
                        <span class="w-8 text-center font-medium" aria-live="polite" x-text="adults">{{ (int) old('adults', 2) }}</span>
                        <button type="button" @click="adults < {{ $maxGroup }} && adults++" :disabled="adults >= {{ $maxGroup }}" aria-label="{{ __('site.fields.more_adults') }}"><x-glyph name="plus" size="18" /></button>
                    </div>
                    <input type="hidden" name="adults" :value="adults" value="{{ (int) old('adults', 2) }}">
                </div>
                <div>
                    <span id="b-children" class="form-label">{{ __('site.fields.children') }}</span>
                    <div class="stepper" role="group" aria-labelledby="b-children">
                        <button type="button" @click="children > 0 && children--" :disabled="children <= 0" aria-label="{{ __('site.fields.fewer_children') }}"><x-glyph name="minus" size="18" /></button>
                        <span class="w-8 text-center font-medium" aria-live="polite" x-text="children">{{ (int) old('children', 0) }}</span>
                        <button type="button" @click="children < 20 && children++" :disabled="children >= 20" aria-label="{{ __('site.fields.more_children') }}"><x-glyph name="plus" size="18" /></button>
                    </div>
                    <input type="hidden" name="children" :value="children" value="{{ (int) old('children', 0) }}">
                </div>
            </div>
            @foreach (['adults', 'children'] as $f)
                @if ($errorsBag->has($f))<p class="form-error">{{ $errorsBag->first($f) }}</p>@endif
            @endforeach

            @if ($departures->isNotEmpty())
                <x-field name="trip_departure_id" :label="__('site.fields.departure')" bag="booking">
                    <select id="f-trip_departure_id" name="trip_departure_id" x-model="departure" x-ref="departure" class="form-control" @if ($errorsBag->has('trip_departure_id')) aria-invalid="true" aria-describedby="f-trip_departure_id-error" @endif>
                        <option value="">{{ __('site.booking.other_date') }}</option>
                        @foreach ($departures as $d)
                            <option value="{{ $d->id }}" @selected(old('trip_departure_id') == $d->id)>{{ $d->starts_on->translatedFormat('j M Y') }} · {{ $d->status->getLabel() }}</option>
                        @endforeach
                    </select>
                </x-field>
                <div x-show="!departure">
                    <x-field name="preferred_date" type="date" :label="__('site.fields.preferred_date')" bag="booking" :min="now()->addDay()->toDateString()" />
                </div>
            @else
                <x-field name="preferred_date" type="date" :label="__('site.fields.preferred_date')" required bag="booking" :min="now()->addDay()->toDateString()" />
            @endif

            <x-field name="country" :label="__('site.fields.country')" bag="booking" autocomplete="country-name" maxlength="80" />

            <x-field name="notes" :label="__('site.fields.notes')" bag="booking">
                <textarea id="f-notes" name="notes" rows="3" maxlength="2000" class="form-control" placeholder="{{ __('site.booking.notes_placeholder') }}">{{ old('notes') }}</textarea>
            </x-field>

            <div class="flex items-center justify-between border-t border-line pt-4 text-sm" x-show="true" x-cloak>
                <span class="text-muted">{{ __('site.booking.estimate') }}</span>
                <strong class="text-lg font-medium" x-text="new Intl.NumberFormat('{{ app()->getLocale() === 'ar' ? 'ar-EG' : 'en-US' }}', { style: 'currency', currency: '{{ $bookable->currency }}', maximumFractionDigits: 0 }).format(total)"></strong>
            </div>

            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="privacy" value="1" class="mt-1 size-4 accent-[#17140f]" @checked(old('privacy')) required @if ($errorsBag->has('privacy')) aria-invalid="true" @endif>
                <span>{!! __('site.forms.privacy', ['link' => '<a href="'.lroute('privacy').'" class="link-underline" target="_blank">'.e(__('site.footer.privacy')).'</a>']) !!}</span>
            </label>
            @if ($errorsBag->has('privacy'))<p class="form-error">{{ $errorsBag->first('privacy') }}</p>@endif

            <button class="btn btn-gold w-full" :disabled="sending">
                <span x-show="!sending">{{ __('site.booking.submit') }}</span>
                <span x-show="sending" x-cloak>{{ __('site.forms.sending') }}</span>
            </button>
            <a href="{{ $site->contact->whatsappUrl(__('site.booking.ask_message', ['title' => $bookable->title])) }}" target="_blank" rel="noopener" class="btn btn-line w-full"><x-glyph name="whatsapp" /> {{ __('site.booking.ask_whatsapp') }}</a>
        </form>
    @endif
</div>

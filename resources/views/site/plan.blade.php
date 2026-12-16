@extends('layouts.site', ['seo' => ['title' => __('site.plan.title'), 'description' => __('site.plan.intro')]])

@php
    $stepFields = [
        0 => ['destinations', 'destinations.*', 'other_destinations', 'experiences', 'experiences.*'],
        1 => ['arrival_date', 'departure_date', 'adults', 'children'],
        2 => ['budget_range', 'accommodation'],
        3 => ['name', 'email', 'phone', 'requirements', 'privacy'],
    ];
    // After a failed submit, open the first step that has an error.
    $firstErrorStep = collect($stepFields)->search(fn ($fields) => collect($fields)->contains(fn ($f) => $errors->has($f))) ?: 0;
    $selected = array_map('intval', (array) old('destinations', array_filter([$preselected])));
    $chosenExperiences = (array) old('experiences', []);
@endphp

@section('content')
    <x-page-hero :title="__('site.plan.title')" :subtitle="__('site.plan.intro')" :eyebrow="__('site.plan.eyebrow')" :crumbs="[__('site.plan.title') => null]" />

    <section id="plan" class="wrap grid scroll-mt-24 gap-12 py-12 md:py-16 lg:grid-cols-[1fr_340px]">
        <div>
            @if ($done = session('plan'))
                <div class="alert-success text-center" role="status" tabindex="-1" x-data x-init="$el.focus()">
                    <span class="mx-auto mb-4 grid size-14 place-items-center rounded-full bg-success/10"><x-glyph name="check" size="28" /></span>
                    <h2 class="display text-[34px] text-body">{{ __('site.plan.done.title') }}</h2>
                    <p class="mt-3 text-body">{{ __('site.plan.done.text') }}</p>
                    <p class="mt-4 text-sm text-body">{!! __('site.booking.done.reference', ['reference' => '<strong dir="ltr">'.e($done['reference']).'</strong>', 'email' => e($done['email'])]) !!}</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ lroute('trips.index') }}" class="btn btn-dark">{{ __('site.plan.done.browse') }}</a>
                        <a href="{{ $site->contact->whatsappUrl(__('site.plan.done.whatsapp_message', ['reference' => $done['reference']])) }}" class="btn btn-whatsapp" target="_blank" rel="noopener"><x-glyph name="whatsapp" /> WhatsApp</a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ lroute('plan.store') }}" novalidate
                      x-data="{ ...sendingForm(), step: {{ $firstErrorStep }}, total: 4, js: true,
                          next() { if (this.check()) { this.step++; this.$nextTick(() => this.$refs.top.scrollIntoView({ behavior: 'smooth' })) } },
                          back() { this.step--; this.$nextTick(() => this.$refs.top.scrollIntoView({ behavior: 'smooth' })) },
                          check() {
                              const panel = this.$refs['step' + this.step];
                              const invalid = [...panel.querySelectorAll('input, select, textarea')].find(el => !el.checkValidity());
                              if (this.step === 0 && !panel.querySelector('[name=\'destinations[]\']:checked') && !panel.querySelector('[name=other_destinations]').value.trim()) {
                                  this.$refs.destError.hidden = false; this.$refs.destError.focus(); return false;
                              }
                              if (invalid) { invalid.reportValidity(); return false; }
                              return true;
                          } }"
                      @submit="if (!check()) { $event.preventDefault(); return } submit($event)">
                    @csrf
                    <x-honeypot />

                    <div x-ref="top" class="mb-8 scroll-mt-28" x-show="js" x-cloak>
                        <div class="mb-2.5 flex justify-between text-sm text-muted">
                            <span>{{ __('site.plan.step') }} <span x-text="step + 1"></span> / 4</span>
                            <span x-text="@js(__('site.plan.step_titles'))[step]"></span>
                        </div>
                        <div class="h-1 rounded bg-[#ece3d3]" role="progressbar" aria-valuemin="1" aria-valuemax="4" :aria-valuenow="step + 1" aria-label="{{ __('site.plan.progress') }}">
                            <div class="h-1 rounded bg-gold transition-all" :style="`width: ${(step + 1) * 25}%`"></div>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert-error mb-6" role="alert">{{ __('site.forms.fix_errors') }}</div>
                    @endif

                    {{-- Step 1: where and what --}}
                    <fieldset x-ref="step0" x-show="step === 0" class="space-y-8">
                        <legend class="display mb-6 text-[32px]">{{ __('site.plan.where') }}</legend>
                        <div>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($destinations as $d)
                                    <label class="relative flex min-h-14 cursor-pointer items-center justify-between gap-3 rounded-[14px] border border-line-strong bg-white px-4 py-3 has-[:checked]:border-[1.5px] has-[:checked]:border-ink has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-gold">
                                        <span class="text-[15px] font-medium">{{ $d->name }}</span>
                                        <input type="checkbox" name="destinations[]" value="{{ $d->id }}" class="size-5 accent-[#17140f]" @checked(in_array($d->id, $selected, true))>
                                    </label>
                                @endforeach
                            </div>
                            <p x-ref="destError" hidden tabindex="-1" class="form-error">{{ __('site.validation.destinations') }}</p>
                            @error('destinations')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <x-field name="other_destinations" :label="__('site.plan.other_destinations')" :hint="__('site.plan.other_hint')" maxlength="255" />
                        <fieldset>
                            <legend class="form-label mb-3">{{ __('site.plan.experiences_label') }}</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($experiences as $key)
                                    <label><input type="checkbox" name="experiences[]" value="{{ $key }}" class="sr-only" @checked(in_array($key, $chosenExperiences, true))><span class="pill">{{ __('site.plan.experiences.'.$key) }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    </fieldset>

                    {{-- Step 2: when and who --}}
                    <fieldset x-ref="step1" x-show="step === 1" x-cloak="js" class="mt-12 space-y-6" :class="js && 'mt-0'">
                        <legend class="display mb-6 text-[32px]">{{ __('site.plan.when') }}</legend>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="arrival_date" type="date" :label="__('site.fields.arrival_date')" required :min="now()->addDay()->toDateString()" />
                            <x-field name="departure_date" type="date" :label="__('site.fields.departure_date')" required :min="now()->addDays(2)->toDateString()" />
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="adults" type="number" :label="__('site.fields.adults')" required min="1" max="50" :value="2" inputmode="numeric" />
                            <x-field name="children" type="number" :label="__('site.fields.children')" min="0" max="30" :value="0" inputmode="numeric" />
                        </div>
                    </fieldset>

                    {{-- Step 3: budget and stay --}}
                    <fieldset x-ref="step2" x-show="step === 2" x-cloak="js" class="mt-12 space-y-8" :class="js && 'mt-0'">
                        <legend class="display mb-6 text-[32px]">{{ __('site.plan.budget_title') }}</legend>
                        <fieldset>
                            <legend class="form-label mb-3">{{ __('site.fields.budget') }} <span class="text-danger" aria-hidden="true">*</span></legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach ($budgets as $budget)
                                    <label class="flex min-h-14 cursor-pointer items-center gap-3 rounded-[14px] border border-line-strong bg-white px-4 has-[:checked]:border-[1.5px] has-[:checked]:border-ink">
                                        <input type="radio" name="budget_range" value="{{ $budget->value }}" required class="size-4 accent-[#17140f]" @checked(old('budget_range') === $budget->value)>
                                        <span>{{ $budget->getLabel() }} <span class="text-sm text-muted">{{ __('site.plan.per_person') }}</span></span>
                                    </label>
                                @endforeach
                            </div>
                            @error('budget_range')<p class="form-error">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset>
                            <legend class="form-label mb-3">{{ __('site.fields.accommodation') }}</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($accommodations as $a)
                                    <label><input type="radio" name="accommodation" value="{{ $a->value }}" class="sr-only" @checked(old('accommodation') === $a->value)><span class="pill">{{ $a->getLabel() }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    </fieldset>

                    {{-- Step 4: contact --}}
                    <fieldset x-ref="step3" x-show="step === 3" x-cloak="js" class="mt-12 space-y-5" :class="js && 'mt-0'">
                        <legend class="display mb-6 text-[32px]">{{ __('site.plan.details') }}</legend>
                        <x-field name="name" :label="__('site.fields.name')" required autocomplete="name" maxlength="120" />
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="email" type="email" :label="__('site.fields.email')" required autocomplete="email" />
                            <x-field name="phone" type="tel" :label="__('site.fields.phone')" required autocomplete="tel" placeholder="+44 7700 900123" :hint="__('site.fields.phone_hint')" />
                        </div>
                        <x-field name="requirements" :label="__('site.fields.requirements')">
                            <textarea id="f-requirements" name="requirements" rows="5" maxlength="3000" class="form-control" placeholder="{{ __('site.plan.requirements_placeholder') }}">{{ old('requirements') }}</textarea>
                        </x-field>
                        <label class="flex items-start gap-3 text-sm">
                            <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 accent-[#17140f]" @checked(old('privacy'))>
                            <span>{!! __('site.forms.privacy', ['link' => '<a href="'.lroute('privacy').'" class="link-underline" target="_blank">'.e(__('site.footer.privacy')).'</a>']) !!}</span>
                        </label>
                        @error('privacy')<p class="form-error">{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="mt-10 flex flex-wrap gap-3 border-t border-line pt-6">
                        <button type="button" class="btn btn-line" x-show="step > 0" x-cloak @click="back()"><x-glyph name="arrow-left" size="18" /> {{ __('site.plan.back') }}</button>
                        <button type="button" class="btn btn-dark ms-auto" x-show="step < total - 1" x-cloak @click="next()">{{ __('site.plan.next') }} <x-glyph name="arrow" size="18" /></button>
                        {{-- Without JavaScript every step is visible and this is the only button. --}}
                        <button class="btn btn-gold ms-auto" x-show="!js || step === total - 1" :disabled="sending">
                            <span x-show="!sending">{{ __('site.plan.submit') }}</span>
                            <span x-show="sending" x-cloak>{{ __('site.forms.sending') }}</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <aside class="space-y-5 lg:pt-16">
            <div class="rounded-[22px] bg-nile p-7 text-[#f3eee4]">
                <h2 class="display mb-4 text-[26px] text-white">{{ __('site.plan.how_title') }}</h2>
                <ol class="space-y-4">
                    @foreach (__('site.plan.steps') as $i => $step)
                        <li class="flex gap-3"><span class="grid size-7 shrink-0 place-items-center rounded-full border border-[#e9c987] text-xs text-[#e9c987]">{{ $i + 1 }}</span>{{ $step }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-[22px] border border-line bg-white p-7">
                <p class="mb-4 text-[15px]">{{ __('site.plan.rather_talk') }}</p>
                <a href="{{ $site->contact->whatsappUrl(__('site.whatsapp.prefill')) }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full"><x-glyph name="whatsapp" /> {{ __('site.whatsapp.chat') }}</a>
            </div>
        </aside>
    </section>
@endsection

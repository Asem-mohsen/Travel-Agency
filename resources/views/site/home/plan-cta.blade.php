<section class="section !pt-0">
    <div class="wrap">
        <div class="relative grid items-center gap-14 overflow-hidden rounded-[28px] bg-nile px-6 py-8 text-[#f3eee4] md:px-16 md:py-[72px] lg:grid-cols-[1.05fr_1fr]">
            <div>
                @if ($section->eyebrow)
                    <p class="eyebrow !text-[#e9c987]">{{ $section->eyebrow }}</p>
                @endif
                <h2 class="display text-[38px] text-white md:text-[56px]">{{ $section->title }}</h2>
                @if ($section->subtitle)
                    <p class="mt-5 mb-8 max-w-[480px] text-[17px] text-[#f3eee4]/80">{{ $section->subtitle }}</p>
                @endif
                <ol class="mb-9 flex flex-col gap-3.5">
                    @foreach (__('site.plan.steps') as $i => $step)
                        <li class="flex items-center gap-3.5">
                            <span class="grid size-8 shrink-0 place-items-center rounded-full border border-[#e9c987] text-[13px] text-[#e9c987]">{{ $i + 1 }}</span>{{ $step }}
                        </li>
                    @endforeach
                </ol>
                <a href="{{ \App\Support\Locale::path($section->cta_url ?: '/plan-your-trip') }}" class="btn btn-gold w-full sm:w-auto">{{ $section->cta_label ?: __('site.nav.plan') }}</a>
            </div>
            <div class="hidden rounded-[22px] bg-paper p-7 text-body shadow-[0_40px_80px_-30px_rgba(0,0,0,.5)] md:block" aria-hidden="true">
                <div class="mb-2.5 flex justify-between text-xs text-muted"><span>{{ __('site.plan.step_of', ['step' => 1, 'total' => 4]) }}</span><span>{{ __('site.plan.step_titles.0') }}</span></div>
                <div class="mb-6 h-1 rounded bg-[#ece3d3]"><div class="h-1 w-1/4 rounded bg-gold"></div></div>
                <p class="display mb-4 text-[30px]">{{ __('site.plan.where') }}</p>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach ($site->destinations()->take(5) as $d)
                        <a href="{{ lroute('plan.create', ['destination' => $d->slug]) }}" tabindex="-1" @class(['flex justify-between rounded-[14px] px-4 py-3.5 text-sm no-underline', 'border-[1.5px] border-ink font-medium' => $loop->index < 2, 'border border-line-strong' => $loop->index >= 2])>
                            {{ $d->name }}@if ($loop->index < 2)<span class="text-gold-text">✓</span>@endif
                        </a>
                    @endforeach
                    <span class="rounded-[14px] border border-line-strong px-4 py-3.5 text-sm">{{ __('site.plan.somewhere_else') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

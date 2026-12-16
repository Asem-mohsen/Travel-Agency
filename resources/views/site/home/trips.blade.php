@if ($trips->isNotEmpty())
    <section class="section bg-sand" x-data="{ tab: 'all', cats: @js($trips->map(fn ($t) => $t->categories->pluck('slug'))->values()), shown(i) { if (this.tab === 'all') return i < 3; return this.cats.map((c, j) => c.includes(this.tab) ? j : -1).filter(j => j >= 0).slice(0, 3).includes(i) } }">
        <div class="wrap">
            <x-section-heading :eyebrow="$section->eyebrow" :title="$section->title" :subtitle="$section->subtitle"
                               :link="\App\Support\Locale::path($section->cta_url ?: '/trips')" :link-label="$section->cta_label ?: __('site.home.all_trips')" />

            @if ($tripCategories->count() > 1)
                <div class="-mx-5 mb-8 flex gap-2 overflow-x-auto px-5 md:mx-0 md:flex-wrap md:px-0" role="group" aria-label="{{ __('site.home.filter_trips') }}">
                    <button type="button" class="pill" :aria-pressed="(tab === 'all').toString()" @click="tab = 'all'">{{ __('site.common.all') }}</button>
                    @foreach ($tripCategories as $category)
                        <button type="button" class="pill" :aria-pressed="(tab === '{{ $category->slug }}').toString()" @click="tab = '{{ $category->slug }}'">{{ $category->name }}</button>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($trips as $trip)
                    {{-- First three show by default; tabs show up to three matching trips. --}}
                    <div x-show="shown({{ $loop->index }})"
                         @if ($loop->index >= 3) x-cloak @endif>
                        <x-trip-card :trip="$trip" class="h-full" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($destinations->isNotEmpty())
    <section class="section">
        <div class="wrap">
            <x-section-heading :eyebrow="$section->eyebrow" :title="$section->title" :subtitle="$section->subtitle"
                               :link="lroute('trips.index')" :link-label="__('site.home.all_trips')" />
            <div class="-mx-5 flex snap-x snap-mandatory gap-3.5 overflow-x-auto px-5 pb-2 md:mx-0 md:grid md:grid-cols-2 md:gap-[18px] md:overflow-visible md:px-0 lg:auto-rows-[270px] lg:grid-cols-4">
                @foreach ($destinations as $destination)
                    <x-destination-card :destination="$destination" :size="$loop->first ? 'big' : 'normal'"
                        @class(['shrink-0 basis-[78%] snap-start min-h-[400px] md:min-h-[270px] md:basis-auto', 'lg:col-span-2 lg:row-span-2' => $loop->first, 'lg:col-span-2' => $loop->index === 3]) />
                @endforeach
            </div>
        </div>
    </section>
@endif

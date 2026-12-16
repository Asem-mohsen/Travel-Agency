@if ($gallery->isNotEmpty())
    <section class="section">
        <div class="wrap">
            <x-section-heading :eyebrow="$section->eyebrow" :title="$section->title" :subtitle="$section->subtitle"
                :link="$site->social->instagram" :link-label="$site->social->instagram ? __('site.home.follow_instagram') : null" />
            <div class="grid auto-rows-[160px] grid-cols-2 gap-4 lg:auto-rows-[220px] lg:grid-cols-4">
                @foreach ($gallery as $item)
                    @php $layout = [0 => 'row-span-2', 1 => 'lg:col-span-2', 5 => 'row-span-2 lg:row-span-1'][$loop->index] ?? ''; @endphp
                    <figure class="relative overflow-hidden rounded-2xl {{ $layout }}">
                        <x-picture :model="$item" collection="image" :scene="\App\Support\Scene::for($item->destination)" :alt="$item->caption ?? ''" sizes="(min-width: 1024px) 25vw, 50vw" />
                        @if ($item->caption)
                            <figcaption class="absolute start-4 bottom-3.5 text-[13px] text-white [text-shadow:0_1px_8px_rgba(0,0,0,.5)]">{{ $item->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($reviews->isNotEmpty())
    <section class="section bg-sand">
        <div class="wrap">
            <x-section-heading :eyebrow="$section->eyebrow"
                :title="$reviewStats['count'] >= 5 ? __('site.reviews.rated', ['avg' => number_format($reviewStats['avg'], 1), 'count' => $reviewStats['count']]) : $section->title"
                :link="\App\Support\Locale::path($section->cta_url ?: '/reviews')" :link-label="$section->cta_label ?: __('site.reviews.all')" />
            <div class="-mx-5 flex snap-x snap-mandatory gap-6 overflow-x-auto px-5 pb-2 md:mx-0 md:grid md:grid-cols-2 md:overflow-visible md:px-0 lg:grid-cols-3">
                @foreach ($reviews as $review)
                    <x-review-card :review="$review" class="shrink-0 basis-[86%] snap-start md:basis-auto" />
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($activities->isNotEmpty())
    <section class="section">
        <div class="wrap">
            <x-section-heading :eyebrow="$section->eyebrow" :title="$section->title" :subtitle="$section->subtitle"
                               :link="\App\Support\Locale::path($section->cta_url ?: '/activities')" :link-label="$section->cta_label ?: __('site.home.all_activities')" />
            <div class="rail">
                @foreach ($activities as $activity)
                    <x-activity-card :activity="$activity" class="shrink-0 basis-[72%] sm:basis-[280px]" />
                @endforeach
            </div>
        </div>
    </section>
@endif

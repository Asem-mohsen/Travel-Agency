<?php

namespace Database\Seeders;

use App\Enums\BookingMode;
use App\Enums\CategoryType;
use App\Enums\DepartureStatus;
use App\Enums\InclusionType;
use App\Enums\PublishStatus;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require __DIR__.'/data/categories.php' as $type => $categories) {
            foreach ($categories as $i => $category) {
                Category::updateOrCreate(
                    ['type' => CategoryType::from($type), 'slug' => $category['slug']],
                    ['name' => $category['name'], 'icon' => $category['icon'], 'sort_order' => $i, 'is_active' => true],
                );
            }
        }

        foreach (require __DIR__.'/data/destinations.php' as $i => $destination) {
            Destination::updateOrCreate(['slug' => $destination['slug']], [
                'name' => $destination['name'],
                'summary' => $destination['summary'],
                'description' => $destination['description'],
                'is_featured' => $destination['featured'],
                'is_published' => true,
                'sort_order' => $i,
            ]);
        }

        $destinations = Destination::pluck('id', 'slug');
        $tripCategories = Category::forTrips()->pluck('id', 'slug');
        $activityCategories = Category::forActivities()->pluck('id', 'slug');

        $trips = require __DIR__.'/data/trips.php';
        $info = $trips['info'];
        unset($trips['info']);

        foreach ($trips as $i => $data) {
            $trip = Trip::updateOrCreate(['slug' => $data['slug']], [
                'title' => $data['title'],
                'summary' => $data['summary'],
                'overview' => $data['overview'],
                'highlights' => $data['highlights'],
                'duration_days' => $data['days'],
                'duration_nights' => max(0, $data['days'] - 1),
                'price' => $data['price'],
                'discount_price' => $data['discount'],
                'currency' => 'USD',
                'max_group_size' => $data['group'],
                'private_available' => true,
                'meeting_point' => $data['meeting'],
                'meeting_lat' => $data['lat'],
                'meeting_lng' => $data['lng'],
                'important_info' => $info,
                'booking_mode' => $data['days'] >= 5 ? BookingMode::FixedDates : BookingMode::OnRequest,
                'status' => PublishStatus::Published,
                'is_featured' => $data['featured'],
                'published_at' => now()->subDays(60 - $i),
                'sort_order' => 100 - $data['popularity'],
            ]);

            $trip->destinations()->sync(collect($data['destinations'])->mapWithKeys(fn ($slug, $order) => [$destinations[$slug] => ['sort_order' => $order]]));
            $trip->categories()->sync(collect($data['categories'])->mapWithKeys(fn ($slug, $order) => [$tripCategories[$slug] => ['is_primary' => $order === 0]]));

            $trip->itineraryDays()->delete();
            foreach ($data['itinerary'] as $n => $day) {
                $trip->itineraryDays()->create([
                    'day_number' => $n + 1,
                    'title' => ['en' => $day['te'], 'ar' => $day['ta']],
                    'location' => ['en' => $day['le'], 'ar' => $day['la']],
                    'description' => ['en' => $day['de'], 'ar' => $day['da']],
                    'meals' => $day['meals'],
                ]);
            }

            $trip->inclusions()->delete();
            foreach ([InclusionType::Included->value => $data['included'], InclusionType::Excluded->value => $data['excluded']] as $type => $items) {
                foreach ($items as $order => [$en, $ar]) {
                    $trip->inclusions()->create(['type' => $type, 'text' => ['en' => $en, 'ar' => $ar], 'sort_order' => $order]);
                }
            }

            $trip->departures()->delete();
            if ($trip->booking_mode === BookingMode::FixedDates) {
                foreach ([21, 35, 49, 63, 91] as $k => $offset) {
                    $start = today()->addDays($offset)->next('Saturday');
                    $trip->departures()->create([
                        'starts_on' => $start,
                        'ends_on' => $start->copy()->addDays($data['days'] - 1),
                        'seats_total' => $data['group'],
                        'seats_left' => $k === 0 ? 2 : $data['group'] - $k,
                        'status' => $k === 0 ? DepartureStatus::FewLeft : DepartureStatus::Open,
                    ]);
                }
            }
        }

        foreach (require __DIR__.'/data/activities.php' as $i => $data) {
            Activity::updateOrCreate(['slug' => $data['slug']], [
                'destination_id' => $destinations[$data['dest']],
                'category_id' => $activityCategories[$data['cat']],
                'title' => $data['title'],
                'summary' => $data['summary'],
                'description' => $data['desc'],
                'duration_label' => $data['dur'],
                'duration_minutes' => $data['min'],
                'price' => $data['price'],
                'currency' => 'USD',
                'included' => $data['inc'],
                'requirements' => $data['req'],
                'availability' => $data['avail'],
                'status' => PublishStatus::Published,
                'is_featured' => $data['featured'],
                'published_at' => now()->subDays(30 - $i),
                'sort_order' => $i,
            ]);
        }

        // Related activities shown on each trip page: the ones in the trip's destinations.
        Trip::with('destinations')->get()->each(function (Trip $trip) {
            $related = Activity::whereIn('destination_id', $trip->destinations->pluck('id'))->orderBy('sort_order')->limit(3)->pluck('id');
            $trip->activities()->sync($related->mapWithKeys(fn ($id, $order) => [$id => ['sort_order' => $order]]));
        });
    }
}

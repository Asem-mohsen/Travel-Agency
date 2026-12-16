<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\BudgetRange;
use App\Enums\InquiryStatus;
use App\Enums\ReviewSource;
use App\Enums\ReviewStatus;
use App\Enums\TripRequestStatus;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\TeamMember;
use App\Models\Trip;
use App\Models\TripRequest;
use App\Models\User;
use App\Services\ReferenceGenerator;
use App\Support\Permissions;
use Illuminate\Database\Seeder;

/**
 * Sample reviews, team, staff and sales records so the site and dashboard have something to show.
 * Never runs in production: these are not real customers.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Skipped demo content in production.');

            return;
        }

        $refs = app(ReferenceGenerator::class);
        $trips = Trip::pluck('id', 'slug');

        $reviews = [
            ['Sarah Mitchell', 'United Kingdom', 'classic-egypt-cairo-luxor-aswan', 5, 'en', 'Our guide Mona made every temple come alive. Flying between cities saved us days, and Abu Simbel at sunrise was the highlight of our year.'],
            ['Daniel Weber', 'Germany', 'nile-cruise-luxor-to-aswan', 5, 'en', 'The dahabiya felt like a private yacht. Ten cabins, excellent food and no crowds at Edfu because the captain timed it perfectly.'],
            ['Ahmed Al-Mansouri', 'United Arab Emirates', 'white-desert-bahariya-camping', 5, 'ar', 'تجربة لا تُنسى. التخييم بين تكوينات الصحراء البيضاء والعشاء البدوي تحت النجوم كانا أجمل ما في الرحلة.'],
            ['Laura Bianchi', 'Italy', 'pyramids-sphinx-saqqara-private-day', 5, 'en', 'We reached the pyramids before the buses. Lunch in Saqqara was home-cooked and delicious.'],
            ['James Carter', 'United States', 'family-nile-and-red-sea-holiday', 5, 'en', 'Perfect pace for our kids (7 and 10). The hieroglyph workshop was a hit and the Hurghada resort was spotless.'],
            ['Noura Al-Saud', 'Saudi Arabia', 'red-sea-escape-hurghada', 4, 'ar', 'الشاطئ رائع ورحلة جزيرة الجفتون ممتازة. التنظيم دقيق والرد على واتساب سريع جدًا.'],
            ['Emma Dubois', 'France', 'luxor-west-bank-valley-of-the-kings', 5, 'en', 'Our Egyptologist knew which tombs would be quiet. We had Ramesses VI almost to ourselves.'],
            ['Kenji Tanaka', 'Japan', 'abu-simbel-sunrise-from-aswan', 5, 'en', 'An early start but worth every minute. Smooth pickup and a very knowledgeable guide.'],
            ['Hana Novak', 'Czech Republic', 'siwa-oasis-salt-lakes-shali', 4, 'en', 'Siwa is magical. The drive is long, but floating in the salt lakes and the sunset at Fatnas made up for it.'],
            ['Omar Haddad', 'Jordan', 'islamic-and-coptic-cairo-walk', 5, 'ar', 'جولة رائعة في شارع المعز مع مرشد يعرف تاريخ كل مبنى. أنصح بها بشدة.'],
        ];

        foreach ($reviews as $i => [$name, $country, $slug, $rating, $locale, $body]) {
            Review::updateOrCreate(['customer_name' => $name], [
                'trip_id' => $trips[$slug] ?? null,
                'country' => $country,
                'rating' => $rating,
                'body' => $body,
                'locale' => $locale,
                'travelled_on' => now()->subMonths($i + 1)->startOfMonth(),
                'source' => ReviewSource::Manual,
                'status' => ReviewStatus::Approved,
                'is_featured' => $i < 6,
            ]);
        }

        Review::updateOrCreate(['customer_name' => 'Pending Reviewer'], [
            'activity_id' => Activity::where('slug', 'hot-air-balloon-over-luxor')->value('id'),
            'country' => 'Canada', 'rating' => 5, 'locale' => 'en',
            'body' => 'Sample review waiting for moderation in the admin panel.',
            'source' => ReviewSource::Website, 'status' => ReviewStatus::Pending,
        ]);

        $team = [
            ['Mona Hassan', 'Lead Egyptologist', 'كبيرة خبراء المصريات'],
            ['Karim Fawzy', 'Head of Operations', 'مدير العمليات'],
            ['Yasmin Adel', 'Travel Designer', 'مصممة رحلات'],
            ['Tarek Saleh', 'Desert Expedition Lead', 'قائد رحلات الصحراء'],
        ];
        foreach ($team as $i => [$name, $en, $ar]) {
            TeamMember::updateOrCreate(['name' => $name], ['role' => ['en' => $en, 'ar' => $ar], 'sort_order' => $i, 'is_published' => true]);
        }

        // Homepage gallery. Without uploaded photos each item shows its destination's illustration.
        $gallery = [
            ['luxor', 'Sunrise balloons over the West Bank', 'مناطيد الشروق فوق البر الغربي'],
            ['aswan', 'Felucca on the Nile, Aswan', 'فلوكة على النيل في أسوان'],
            ['cairo-giza', 'Caravan at dusk, Giza plateau', 'قافلة عند الغروب في هضبة الجيزة'],
            ['hurghada', 'Giftun Island reef', 'شعاب جزيرة الجفتون'],
            ['white-desert', 'The White Desert at night', 'الصحراء البيضاء ليلًا'],
            ['alexandria', 'The Corniche at golden hour', 'الكورنيش في الساعة الذهبية'],
        ];
        foreach ($gallery as $i => [$slug, $en, $ar]) {
            GalleryItem::updateOrCreate(['sort_order' => $i], [
                'caption' => ['en' => $en, 'ar' => $ar],
                'destination_id' => Destination::where('slug', $slug)->value('id'),
                'is_published' => true,
            ]);
        }

        $agent = User::firstOrCreate(['email' => 'agent@pharos.test'], ['name' => 'Yasmin Adel', 'password' => str()->password(20), 'email_verified_at' => now()]);
        $agent->assignRole(Permissions::ROLE_SALES_AGENT);
        $editor = User::firstOrCreate(['email' => 'editor@pharos.test'], ['name' => 'Karim Fawzy', 'password' => str()->password(20), 'email_verified_at' => now()]);
        $editor->assignRole(Permissions::ROLE_CONTENT_EDITOR);

        if (Booking::exists()) {
            return;
        }

        $customers = [
            ['Olivia Brown', 'olivia.brown@example.com', '+44 7700 900123', 'United Kingdom'],
            ['Lukas Schmidt', 'lukas.schmidt@example.com', '+49 151 2345 6789', 'Germany'],
            ['Fatima Zahra', 'fatima.zahra@example.com', '+212 612 345678', 'Morocco'],
            ['Michael Chen', 'michael.chen@example.com', '+1 415 555 0142', 'United States'],
            ['Sofia Rossi', 'sofia.rossi@example.com', '+39 312 345 6789', 'Italy'],
            ['Khalid Al-Harbi', 'khalid.harbi@example.com', '+966 50 123 4567', 'Saudi Arabia'],
        ];
        $statuses = BookingStatus::cases();
        $tripModels = Trip::all();

        foreach (range(0, 17) as $i) {
            [$name, $email, $phone, $country] = $customers[$i % count($customers)];
            $trip = $tripModels[$i % $tripModels->count()];
            $adults = 1 + ($i % 4);
            Booking::create([
                'reference' => $refs->booking(),
                'bookable_type' => $trip->getMorphClass(),
                'bookable_id' => $trip->id,
                'customer_name' => $name, 'email' => $email, 'phone' => $phone, 'country' => $country,
                'adults' => $adults, 'children' => $i % 3 === 0 ? 1 : 0,
                'preferred_date' => now()->addDays(20 + $i * 4),
                'status' => $statuses[$i % count($statuses)],
                'assigned_to' => $i % 2 ? $agent->id : null,
                'estimated_total' => $trip->effectivePrice() * $adults,
                'currency' => 'USD', 'locale' => $i % 5 === 0 ? 'ar' : 'en',
                'created_at' => now()->subDays(($i * 9) % 160),
            ]);
        }

        $tr = TripRequest::create([
            'reference' => $refs->tripRequest(),
            'arrival_date' => now()->addMonths(2), 'departure_date' => now()->addMonths(2)->addDays(10),
            'adults' => 2, 'children' => 2, 'budget_range' => BudgetRange::From2500To5000,
            'experiences' => ['Nile cruise', 'Snorkelling', 'Ancient temples'],
            'name' => 'Rachel Green', 'email' => 'rachel.green@example.com', 'phone' => '+1 212 555 0198',
            'requirements' => 'Travelling with two children aged 6 and 9. We would like a slower pace and a pool at every hotel.',
            'status' => TripRequestStatus::New,
        ]);
        $tr->destinations()->sync(Destination::whereIn('slug', ['luxor', 'aswan', 'hurghada'])->pluck('id'));

        ContactInquiry::create([
            'reference' => $refs->inquiry(),
            'name' => 'Thomas Müller', 'email' => 'thomas.mueller@example.com', 'phone' => '+49 160 555 0101',
            'topic' => 'group', 'message' => 'We are a group of 14 colleagues looking for a 5-day trip in March. Can you send options with a Nile cruise?',
            'status' => InquiryStatus::New,
        ]);
    }
}

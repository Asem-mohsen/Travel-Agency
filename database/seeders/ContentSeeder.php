<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\HomepageSection;
use App\Models\Page;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $t = fn ($en, $ar) => ['en' => $en, 'ar' => $ar];

        $sections = [
            'hero' => [$t('Egypt, crafted by locals', 'مصر بعيون أهلها'), $t('Discover the land of the pharaohs, your way', 'اكتشف أرض الفراعنة على طريقتك'), $t('Private tours, Nile cruises and desert adventures, planned by Egyptologists who live here.', 'جولات خاصة ورحلات نيلية ومغامرات صحراوية يخطط لها خبراء مصريات يعيشون هنا.'), $t('Explore trips', 'استكشف الرحلات'), '/trips'],
            'destinations' => [$t('Where to go', 'إلى أين'), $t('Popular destinations', 'وجهات مميزة'), $t('From the pyramids to the Red Sea, every corner of Egypt has its own story.', 'من الأهرامات إلى البحر الأحمر، لكل ركن في مصر حكايته.'), null, null],
            'trips' => [$t('Featured trips', 'رحلات مختارة'), $t('Journeys our travellers love', 'رحلات يحبها مسافرونا'), $t('Hand-picked itineraries with a fixed price and no surprises.', 'برامج مختارة بعناية بسعر ثابت ودون مفاجآت.'), $t('View all trips', 'كل الرحلات'), '/trips'],
            'activities' => [$t('Things to do', 'أنشطة'), $t('Add an experience', 'أضف تجربة'), $t('Balloons, reefs, feluccas and kitchens. Book on their own or add to any trip.', 'مناطيد وشعاب وفلوكات ومطابخ. احجزها وحدها أو أضفها إلى أي رحلة.'), $t('All activities', 'كل الأنشطة'), '/activities'],
            'why_us' => [$t('Why travel with us', 'لماذا تسافر معنا'), $t('Local experts, personal service', 'خبراء محليون وخدمة شخصية'), null, null, null],
            'plan_cta' => [$t('Tailor-made', 'مصممة لك'), $t('Plan a trip that is entirely yours', 'خطط لرحلة خاصة بك تمامًا'), $t('Tell us your dates, interests and budget. A travel designer replies within 24 hours with a personal itinerary.', 'أخبرنا بمواعيدك واهتماماتك وميزانيتك، وسيرد عليك مصمم رحلات خلال 24 ساعة ببرنامج خاص.'), $t('Plan your trip', 'خطط لرحلتك'), '/plan-your-trip'],
            'testimonials' => [$t('Reviews', 'آراء المسافرين'), $t('What travellers say', 'ماذا يقول المسافرون'), null, $t('Read all reviews', 'كل الآراء'), '/reviews'],
            'gallery' => [$t('Gallery', 'معرض الصور'), $t('Moments from the road', 'لحظات من الطريق'), null, null, null],
            'final_cta' => [null, $t('Ready when you are', 'جاهزون متى كنت جاهزًا'), $t('Message us on WhatsApp or send a request. A real person answers, usually within the hour.', 'راسلنا على واتساب أو أرسل طلبًا. يرد عليك شخص حقيقي، عادةً خلال ساعة.'), $t('Contact us', 'تواصل معنا'), '/contact'],
        ];

        foreach (array_keys($sections) as $order => $key) {
            [$eyebrow, $title, $subtitle, $cta, $url] = $sections[$key];
            HomepageSection::updateOrCreate(['key' => $key], [
                'is_enabled' => true, 'sort_order' => $order,
                'eyebrow' => $eyebrow, 'title' => $title, 'subtitle' => $subtitle, 'cta_label' => $cta, 'cta_url' => $url,
            ]);
        }

        Page::updateOrCreate(['slug' => 'about'], [
            'title' => $t('About us', 'من نحن'),
            'intro' => $t('We are a Cairo-based team of Egyptologists, drivers and travel designers who have shown our country to travellers since 2009.', 'نحن فريق من القاهرة يضم خبراء مصريات وسائقين ومصممي رحلات، نُعرّف المسافرين ببلدنا منذ عام 2009.'),
            'body' => $t(
                '<p>Pharos started with one guide, one minibus and a belief that Egypt is best seen through the eyes of the people who live here. Today our team plans private and small-group journeys across the country, from the pyramids to the oases of the Western Desert.</p><p>Every trip is handled by a real person in our Cairo office, from the first message to the day you fly home.</p>',
                '<p>بدأت فاروس بمرشد واحد وحافلة صغيرة واحدة وإيمان بأن مصر تُرى على أفضل وجه بعيون أهلها. واليوم يخطط فريقنا لرحلات خاصة ومجموعات صغيرة في أنحاء البلاد، من الأهرامات إلى واحات الصحراء الغربية.</p><p>يتولى كل رحلة شخص حقيقي في مكتبنا بالقاهرة، من أول رسالة حتى يوم عودتك.</p>'
            ),
            'status' => PublishStatus::Published,
        ]);

        Page::updateOrCreate(['slug' => 'privacy-policy'], [
            'title' => $t('Privacy policy', 'سياسة الخصوصية'),
            'intro' => $t('Placeholder text. Replace with the agency\'s reviewed privacy policy before launch.', 'نص مؤقت. يُستبدل بسياسة الخصوصية المعتمدة للوكالة قبل الإطلاق.'),
            'body' => $t(
                '<h2>What we collect</h2><p>When you send a booking, trip request or message, we store your name, email, phone number, travel dates and the details you write, so we can reply and arrange your trip.</p><h2>How long we keep it</h2><p>Requests are kept for as long as needed to arrange and support your trip. Ask us at any time to see or delete your data.</p>',
                '<h2>ما نجمعه</h2><p>عند إرسال حجز أو طلب رحلة أو رسالة، نحفظ اسمك وبريدك الإلكتروني ورقم هاتفك ومواعيد سفرك والتفاصيل التي تكتبها، لنتمكن من الرد عليك وترتيب رحلتك.</p><h2>مدة الاحتفاظ</h2><p>نحتفظ بالطلبات طوال المدة اللازمة لترتيب رحلتك ودعمها. يمكنك أن تطلب منا في أي وقت الاطلاع على بياناتك أو حذفها.</p>'
            ),
            'status' => PublishStatus::Published,
        ]);

        Page::updateOrCreate(['slug' => 'terms'], [
            'title' => $t('Terms and conditions', 'الشروط والأحكام'),
            'intro' => $t('Placeholder text. Replace with the agency\'s reviewed terms before launch.', 'نص مؤقت. يُستبدل بالشروط المعتمدة للوكالة قبل الإطلاق.'),
            'body' => $t(
                '<h2>Booking requests</h2><p>Sending a booking request does not confirm a booking. Our team checks availability and confirms by email or WhatsApp, together with payment details.</p><h2>Cancellations</h2><p>Free cancellation up to 14 days before departure unless the trip page says otherwise.</p>',
                '<h2>طلبات الحجز</h2><p>إرسال طلب الحجز لا يعني تأكيده. يتحقق فريقنا من التوفر ويؤكد الحجز عبر البريد الإلكتروني أو واتساب مع تفاصيل الدفع.</p><h2>الإلغاء</h2><p>إلغاء مجاني حتى 14 يومًا قبل موعد الرحلة ما لم تذكر صفحة الرحلة غير ذلك.</p>'
            ),
            'status' => PublishStatus::Published,
        ]);
    }
}

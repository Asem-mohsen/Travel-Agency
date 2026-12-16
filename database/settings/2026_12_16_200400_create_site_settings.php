<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.brand_name', 'Pharos');
        $this->migrator->add('general.tagline', ['en' => 'Egypt, crafted by locals', 'ar' => 'مصر بعيون أهلها']);
        $this->migrator->add('general.logo_path', null);
        $this->migrator->add('general.favicon_path', null);
        $this->migrator->add('general.primary_color', '#163A38');
        $this->migrator->add('general.accent_color', '#B8893B');
        $this->migrator->add('general.default_currency', 'USD');
        $this->migrator->add('general.licence_number', null);

        $this->migrator->add('contact.phone', '+20 2 2735 0000');
        $this->migrator->add('contact.whatsapp', '+20 100 000 0000');
        $this->migrator->add('contact.email', 'hello@pharos.example');
        $this->migrator->add('contact.notifications_email', 'bookings@pharos.example');
        $this->migrator->add('contact.address', ['en' => '12 Sherif Street, Downtown, Cairo, Egypt', 'ar' => '12 شارع شريف، وسط البلد، القاهرة، مصر']);
        $this->migrator->add('contact.office_hours', ['en' => 'Sun – Thu, 9:00 – 18:00 (Cairo time)', 'ar' => 'الأحد – الخميس، 9:00 – 18:00 (بتوقيت القاهرة)']);
        $this->migrator->add('contact.map_embed_url', null);

        $this->migrator->add('social.instagram', 'https://instagram.com/');
        $this->migrator->add('social.facebook', 'https://facebook.com/');
        $this->migrator->add('social.tiktok', null);
        $this->migrator->add('social.youtube', null);
        $this->migrator->add('social.tripadvisor', 'https://www.tripadvisor.com/');

        $this->migrator->add('seo.meta_title', ['en' => 'Pharos – Tailor-made Egypt tours, Nile cruises and desert trips', 'ar' => 'فاروس – رحلات مصر المصممة لك، رحلات النيل والصحراء']);
        $this->migrator->add('seo.meta_description', ['en' => 'Private and small-group tours across Egypt: the pyramids, Luxor, Aswan, the Red Sea and the Western Desert, planned by local experts.', 'ar' => 'جولات خاصة ومجموعات صغيرة في أنحاء مصر: الأهرامات والأقصر وأسوان والبحر الأحمر والصحراء الغربية، يخطط لها خبراء محليون.']);
        $this->migrator->add('seo.og_image_path', null);
        $this->migrator->add('seo.allow_indexing', true);
        $this->migrator->add('seo.google_analytics_id', null);
    }
};

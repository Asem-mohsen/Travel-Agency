<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('seo.google_tag_manager_id', null);
    }

    public function down(): void
    {
        $this->migrator->delete('seo.google_tag_manager_id');
    }
};

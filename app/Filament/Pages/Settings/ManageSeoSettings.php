<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Bilingual;
use App\Settings\SeoSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSeoSettings extends BaseSettingsPage
{
    protected static string $settings = SeoSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static ?string $navigationLabel = 'SEO';

    protected static ?string $title = 'SEO defaults';

    protected static ?int $navigationSort = 4;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Bilingual::text('meta_title', 'Default page title', required: true, max: 70),
            Bilingual::textarea('meta_description', 'Default description', required: true, rows: 2),
            FileUpload::make('og_image_path')->label('Default share image')->image()->disk('public')->directory('brand')->maxSize(4096)
                ->helperText('1200 × 630 px. Used when a page has no photo of its own.'),
            TextInput::make('google_analytics_id')->label('Google Analytics ID')->regex('/^G-[A-Z0-9]+$/')->placeholder('G-XXXXXXXXXX')
                ->helperText('Uses Consent Mode v2: no cookies until a visitor accepts the banner, then full measurement.'),
            TextInput::make('google_tag_manager_id')->label('Google Tag Manager ID')->regex('/^GTM-[A-Z0-9]+$/')->placeholder('GTM-XXXXXXX')
                ->helperText('Optional. When set, Tag Manager loads instead of the Google Analytics tag, so the container must hold the GA4 tag and its event tags.'),
            Toggle::make('allow_indexing')->label('Let search engines index the site')
                ->helperText('Indexing is always off outside production.'),
        ]);
    }
}

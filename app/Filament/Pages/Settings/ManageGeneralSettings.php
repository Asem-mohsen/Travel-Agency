<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Bilingual;
use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageGeneralSettings extends BaseSettingsPage
{
    protected static string $settings = GeneralSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $navigationLabel = 'Brand';

    protected static ?string $title = 'Brand settings';

    protected static ?int $navigationSort = 1;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make('Identity')->columns(2)->schema([
                TextInput::make('brand_name')->required()->maxLength(40)->helperText('Shown in the header, footer, emails and page titles.'),
                TextInput::make('licence_number')->label('Tourism licence number')->maxLength(40),
                Bilingual::text('tagline', 'Tagline', max: 80)->columnSpanFull(),
                FileUpload::make('logo_path')->label('Logo')->image()->disk('public')->directory('brand')->maxSize(2048)
                    ->acceptedFileTypes(['image/png', 'image/webp', 'image/svg+xml'])->helperText('PNG, WebP or SVG on a transparent background. Without one, the brand name is shown as text.'),
                FileUpload::make('favicon_path')->label('Favicon')->image()->disk('public')->directory('brand')->maxSize(512)
                    ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/svg+xml']),
            ]),
            Section::make('Colours')->columns(3)->schema([
                ColorPicker::make('primary_color')->label('Primary (dark)')->required()->regex('/^#[0-9A-Fa-f]{6}$/'),
                ColorPicker::make('accent_color')->label('Accent (gold)')->required()->regex('/^#[0-9A-Fa-f]{6}$/'),
                Select::make('default_currency')->options(['USD' => 'USD', 'EUR' => 'EUR', 'EGP' => 'EGP'])->required(),
            ]),
        ]);
    }
}

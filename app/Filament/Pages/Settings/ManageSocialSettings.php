<?php

namespace App\Filament\Pages\Settings;

use App\Settings\SocialSettings;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSocialSettings extends BaseSettingsPage
{
    protected static string $settings = SocialSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static ?string $navigationLabel = 'Social media';

    protected static ?int $navigationSort = 3;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components(collect(['instagram', 'facebook', 'tiktok', 'youtube', 'tripadvisor'])
            ->map(fn ($network) => TextInput::make($network)->label(ucfirst($network))->url()->maxLength(255)->prefixIcon(Heroicon::OutlinedLink))
            ->all());
    }
}

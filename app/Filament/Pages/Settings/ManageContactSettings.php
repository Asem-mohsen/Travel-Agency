<?php

namespace App\Filament\Pages\Settings;

use App\Filament\Support\Bilingual;
use App\Settings\ContactSettings;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageContactSettings extends BaseSettingsPage
{
    protected static string $settings = ContactSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static ?string $navigationLabel = 'Contact';

    protected static ?string $title = 'Contact details';

    protected static ?int $navigationSort = 2;

    public function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make()->columns(2)->schema([
                TextInput::make('phone')->tel()->required()->maxLength(32),
                TextInput::make('whatsapp')->label('WhatsApp number')->tel()->required()->maxLength(32)->helperText('International format, for example +20 100 000 0000.'),
                TextInput::make('email')->label('Public email')->email()->required(),
                TextInput::make('notifications_email')->label('Inbox for new requests')->email()->required()
                    ->helperText('New bookings, trip requests and messages are sent here.'),
            ]),
            Bilingual::textarea('address', 'Office address', rows: 2),
            Bilingual::text('office_hours', 'Office hours', max: 120),
            TextInput::make('map_embed_url')->label('Google Maps embed link')->url()->maxLength(1000)
                ->regex('/^https:\/\/(www\.)?google\.[a-z.]+\/maps\/embed/')
                ->helperText('In Google Maps: Share → Embed a map → copy only the address inside src="…".'),
        ]);
    }
}

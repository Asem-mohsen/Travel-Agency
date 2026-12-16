<?php

namespace App\Settings;

use App\Support\Localized;
use Spatie\LaravelSettings\Settings;

class ContactSettings extends Settings
{
    public string $phone;

    public string $whatsapp;

    public string $email;

    /** Inbox that receives new booking, request and inquiry alerts. */
    public string $notifications_email;

    /** @var array<string, string> English and Arabic text keyed by locale */
    public array $address;

    /** @var array<string, string> English and Arabic text keyed by locale */
    public array $office_hours;

    public ?string $map_embed_url;

    public static function group(): string
    {
        return 'contact';
    }

    public function address(): ?string
    {
        return Localized::pick($this->address);
    }

    public function officeHours(): ?string
    {
        return Localized::pick($this->office_hours);
    }

    /** wa.me link with digits only, optionally with a prefilled message. */
    public function whatsappUrl(?string $message = null): string
    {
        $url = 'https://wa.me/'.preg_replace('/\D+/', '', $this->whatsapp);

        return $message ? $url.'?text='.rawurlencode($message) : $url;
    }
}

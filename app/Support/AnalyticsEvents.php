<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Model;

/**
 * Builds the analytics events for the current page view from the item being viewed
 * and from the flash data a successful form submission leaves behind, so a lead is
 * only counted once the server has accepted it.
 *
 * Each event is ['name' => string, 'params' => array, 'email' => ?string]. The email is
 * only used for Google Ads enhanced conversions and never goes into event parameters.
 */
class AnalyticsEvents
{
    /** @return list<array{name: string, params: array<string, mixed>, email: ?string}> */
    public static function forPage(?Model $item): array
    {
        $events = [];
        $ecommerce = $item instanceof Trip || $item instanceof Activity ? self::ecommerce($item) : null;

        if ($ecommerce && ! session('booking')) {
            $events[] = self::event('view_item', $ecommerce);
        }

        if ($done = session('booking')) {
            $events[] = self::event('generate_lead', [
                'form_name' => $item instanceof Activity ? 'booking_activity' : 'booking_trip',
                'lead_reference' => $done['reference'] ?? null,
                ...($ecommerce ?? []),
            ], $done['email'] ?? null);
        }

        if ($done = session('plan')) {
            $events[] = self::event('generate_lead', ['form_name' => 'plan_trip', 'lead_reference' => $done['reference'] ?? null], $done['email'] ?? null);
        }

        if ($done = session('contact')) {
            $events[] = self::event('generate_lead', ['form_name' => 'contact', 'lead_reference' => $done['reference'] ?? null]);
        }

        if (session('website_request')) {
            $events[] = self::event('generate_lead', ['form_name' => 'website_request']);
        }

        if (session('newsletter')) {
            $events[] = self::event('sign_up', ['method' => 'newsletter']);
        }

        if (session('review')) {
            $events[] = self::event('submit_review', ['form_name' => 'review']);
        }

        return $events;
    }

    /** @return array<string, mixed> */
    private static function ecommerce(Trip|Activity $item): array
    {
        $type = $item instanceof Trip ? 'trip' : 'activity';
        $price = $item->effectivePrice();

        return [
            'currency' => $item->currency,
            'value' => $price,
            'items' => [[
                'item_id' => $type.'-'.$item->slug,
                'item_name' => $item->getTranslation('title', 'en', false) ?: $item->title,
                'item_category' => $type,
                'price' => $price,
                'quantity' => 1,
            ]],
        ];
    }

    /** @return array{name: string, params: array<string, mixed>, email: ?string} */
    private static function event(string $name, array $params, ?string $email = null): array
    {
        return ['name' => $name, 'params' => array_filter($params, fn ($v) => $v !== null), 'email' => $email];
    }
}

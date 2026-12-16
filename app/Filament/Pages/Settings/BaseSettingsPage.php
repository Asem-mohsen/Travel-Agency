<?php

namespace App\Filament\Pages\Settings;

use App\Support\Permissions;
use Filament\Pages\SettingsPage;
use Illuminate\Support\Facades\Cache;
use UnitEnum;

abstract class BaseSettingsPage extends SettingsPage
{
    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    public static function canAccess(): bool
    {
        return auth()->user()?->can(Permissions::SETTINGS_VIEW) ?? false;
    }

    public function canEdit(): bool
    {
        return auth()->user()?->can(Permissions::SETTINGS_MANAGE) ?? false;
    }

    protected function afterSave(): void
    {
        Cache::forget('site.shared');
    }
}

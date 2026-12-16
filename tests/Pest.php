<?php

use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');
pest()->extend(TestCase::class)->in('Unit');

/** Roles, the 12-trip catalog and the homepage/pages content: what a fresh install has. */
function seedSite(): void
{
    test()->seed([RolesAndPermissionsSeeder::class, CatalogSeeder::class, ContentSeeder::class]);
}

/** An active staff member with one role. */
function staff(string $role): User
{
    return tap(User::factory()->create(['is_active' => true]))->assignRole($role);
}

/** Form fields that pass the honeypot: an empty trap field and a timestamp old enough. */
function honeypot(): array
{
    return [
        config('honeypot.name_field_name') => '',
        config('honeypot.valid_from_field_name') => encrypt(now()->subMinute()->timestamp),
    ];
}

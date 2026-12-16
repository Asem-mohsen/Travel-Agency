<?php

use App\Filament\Pages\Settings\ManageGeneralSettings;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\ContactInquiries\ContactInquiryResource;
use App\Filament\Resources\Destinations\DestinationResource;
use App\Filament\Resources\GalleryItems\GalleryItemResource;
use App\Filament\Resources\HomepageSections\HomepageSectionResource;
use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Filament\Resources\Trips\Pages\EditTrip;
use App\Filament\Resources\Trips\TripResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Trip;
use App\Models\User;
use App\Support\Permissions;
use Database\Seeders\DemoContentSeeder;
use Livewire\Livewire;

beforeEach(function () {
    seedSite();
    $this->seed(DemoContentSeeder::class);
});

const ALL_RESOURCES = [
    TripResource::class, ActivityResource::class, DestinationResource::class, CategoryResource::class,
    BookingResource::class, TripRequestResource::class, ContactInquiryResource::class, NewsletterSubscriberResource::class,
    ReviewResource::class, HomepageSectionResource::class, PageResource::class, GalleryItemResource::class,
    TeamMemberResource::class, UserResource::class,
];

it('sends guests to the login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get(TripResource::getUrl('index'))->assertRedirect('/admin/login');
});

it('keeps out users without a staff role or with a disabled account', function () {
    $this->actingAs(User::factory()->create(['is_active' => true]))->get('/admin')->assertForbidden();

    $disabled = staff(Permissions::ROLE_MANAGER);
    $disabled->update(['is_active' => false]);
    $this->actingAs($disabled)->get('/admin')->assertForbidden();
});

it('opens every admin screen for a super admin', function (string $resource) {
    $this->actingAs(staff(Permissions::ROLE_SUPER_ADMIN));

    $this->get($resource::getUrl('index'))->assertOk();
})->with(ALL_RESOURCES);

it('opens the dashboard and settings for a super admin', function () {
    $this->actingAs(staff(Permissions::ROLE_SUPER_ADMIN));

    $this->get('/admin')->assertOk();
    $this->get(ManageGeneralSettings::getUrl())->assertOk();
});

it('opens the trip editor with its tabs', function () {
    $this->actingAs(staff(Permissions::ROLE_SUPER_ADMIN));
    $trip = Trip::first();

    $this->get(TripResource::getUrl('create'))->assertOk();
    $this->get(TripResource::getUrl('edit', ['record' => $trip]))->assertOk();

    Livewire::test(EditTrip::class, ['record' => $trip->getRouteKey()])
        ->assertSchemaStateSet(['title.ar' => $trip->getTranslation('title', 'ar'), 'title.en' => $trip->getTranslation('title', 'en')]);
});

it('limits each role to its own areas', function (string $role, array $allowed) {
    $this->actingAs(staff($role));

    foreach (ALL_RESOURCES as $resource) {
        $expected = in_array($resource, $allowed, true) ? 200 : 403;
        expect($this->get($resource::getUrl('index'))->status())->toBe($expected, "{$role} on {$resource}");
    }
})->with([
    'sales agent' => [Permissions::ROLE_SALES_AGENT, [
        BookingResource::class, TripRequestResource::class, ContactInquiryResource::class, NewsletterSubscriberResource::class,
        TripResource::class, ActivityResource::class, DestinationResource::class, CategoryResource::class, ReviewResource::class,
    ]],
    'content editor' => [Permissions::ROLE_CONTENT_EDITOR, [
        TripResource::class, ActivityResource::class, DestinationResource::class, CategoryResource::class, ReviewResource::class,
        HomepageSectionResource::class, PageResource::class, GalleryItemResource::class, TeamMemberResource::class,
    ]],
]);

it('shows settings read-only to managers and keeps staff accounts for super admins', function () {
    $this->actingAs(staff(Permissions::ROLE_MANAGER));

    $this->get(ManageGeneralSettings::getUrl())->assertOk();
    Livewire::test(ManageGeneralSettings::class)->set('data.brand_name', 'Changed')->call('save');
    expect(DB::table('settings')->where('group', 'general')->where('name', 'brand_name')->value('payload'))->not->toContain('Changed');
    $this->get(UserResource::getUrl('create'))->assertForbidden();

    $this->actingAs(staff(Permissions::ROLE_SALES_AGENT))->get(ManageGeneralSettings::getUrl())->assertForbidden();
});

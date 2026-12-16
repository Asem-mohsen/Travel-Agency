<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\GalleryItem;
use App\Models\HomepageSection;
use App\Models\Page;
use App\Models\Review;
use App\Models\TeamMember;
use App\Models\Trip;
use App\Models\TripRequest;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        // Short, stable type names in polymorphic columns instead of class names.
        Relation::enforceMorphMap([
            'trip' => Trip::class,
            'activity' => Activity::class,
            'booking' => Booking::class,
            'trip_request' => TripRequest::class,
            'contact_inquiry' => ContactInquiry::class,
            'user' => User::class,
            'review' => Review::class,
            'destination' => Destination::class,
            'homepage_section' => HomepageSection::class,
            'page' => Page::class,
            'gallery_item' => GalleryItem::class,
            'team_member' => TeamMember::class,
        ]);

        Gate::before(fn (User $user) => $user->hasRole(Permissions::ROLE_SUPER_ADMIN) ? true : null);

        // Public forms: 5 submissions a minute per IP, 20 a day per email address.
        RateLimiter::for('public-forms', fn (Request $request) => [
            Limit::perMinute(5)->by('ip:'.$request->ip()),
            Limit::perDay(20)->by('email:'.strtolower((string) $request->input('email'))),
        ]);
    }
}

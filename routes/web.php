<?php

use App\Http\Controllers\Site\ActivityController;
use App\Http\Controllers\Site\BookingController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\DestinationController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsletterController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PlanTripController;
use App\Http\Controllers\Site\ReviewController;
use App\Http\Controllers\Site\SeoController;
use App\Http\Controllers\Site\TripController;
use App\Http\Controllers\Site\WebsiteRequestController;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoController::class, 'robots'])->name('robots');

/*
 * Every public page exists once per language: English at the root (route names as written),
 * Arabic under /ar (route names prefixed with "ar.").
 */
$site = function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');

    Route::get('trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('trips/{trip:slug}', [TripController::class, 'show'])->name('trips.show');

    Route::get('activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('activities/{activity:slug}', [ActivityController::class, 'show'])->name('activities.show');

    Route::get('plan-your-trip', [PlanTripController::class, 'create'])->name('plan.create');
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('contact', [ContactController::class, 'show'])->name('contact');

    Route::get('about', [PageController::class, 'about'])->name('about');
    Route::get('privacy-policy', [PageController::class, 'show'])->defaults('slug', 'privacy-policy')->name('privacy');
    Route::get('terms', [PageController::class, 'show'])->defaults('slug', 'terms')->name('terms');

    Route::middleware(['throttle:public-forms', 'honeypot'])->group(function () {
        Route::post('trips/{trip:slug}/book', [BookingController::class, 'storeTrip'])->name('trips.book');
        Route::post('activities/{activity:slug}/book', [BookingController::class, 'storeActivity'])->name('activities.book');
        Route::post('plan-your-trip', [PlanTripController::class, 'store'])->name('plan.store');
        Route::post('contact', [ContactController::class, 'store'])->name('contact.store');
        Route::post('reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::post('newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');
        Route::post('website-request', [WebsiteRequestController::class, 'store'])->name('website-request.store');
    });
};

Route::middleware('locale:en')->group($site);
Route::prefix('ar')->name('ar.')->middleware('locale:ar')->group($site);

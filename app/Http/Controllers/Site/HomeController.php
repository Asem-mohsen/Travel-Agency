<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\GalleryItem;
use App\Models\HomepageSection;
use App\Models\Review;
use App\Models\Trip;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $data = [
            'sections' => HomepageSection::query()->where('is_enabled', true)->with('media')->orderBy('sort_order')->get()->keyBy('key'),
            'destinations' => Destination::published()->ordered()->with('media')->withCount(['trips' => fn ($q) => $q->published()])->limit(6)->get(),
            'trips' => Trip::published()->with(['destinations', 'categories', 'media'])->orderByDesc('is_featured')->orderBy('sort_order')->limit(9)->get(),
            'searchCategories' => Category::forTrips()->active()->orderBy('sort_order')->get(),
            'tripCategories' => Category::forTrips()->active()->whereHas('trips', fn ($q) => $q->published())->orderBy('sort_order')->limit(5)->get(),
            'activities' => Activity::published()->with(['destination', 'category', 'media'])->orderByDesc('is_featured')->orderBy('sort_order')->limit(8)->get(),
            'reviews' => Review::visible()->with(['trip', 'activity', 'media'])->orderByDesc('is_featured')->latest()->limit(3)->get(),
            'gallery' => GalleryItem::query()->where('is_published', true)->with(['media', 'destination'])->orderBy('sort_order')->limit(6)->get(),
            'reviewStats' => ['avg' => round((float) Review::visible()->avg('rating'), 1), 'count' => Review::visible()->count()],
        ];

        return view('site.home', $data + ['overHero' => true, 'active' => 'home']);
    }
}

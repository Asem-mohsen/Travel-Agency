<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Trip;
use App\Queries\TripCatalogQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TripController extends Controller
{
    public function index(Request $request, TripCatalogQuery $catalog): View
    {
        $filters = $catalog->filters($request);

        return view('site.trips.index', [
            'trips' => $catalog->paginate($filters),
            'filters' => $filters,
            'activeFilters' => $catalog->activeCount($filters),
            'categories' => Category::forTrips()->active()->orderBy('sort_order')->get(),
            'destinations' => Destination::published()->ordered()->get(),
            'active' => 'trips',
        ]);
    }

    public function show(Trip $trip): View
    {
        abort_unless($trip->isPublished() || request()->user()?->can('catalog.view'), 404);

        $trip->load(['destinations', 'categories', 'itineraryDays', 'inclusions', 'upcomingDepartures', 'media',
            'activities' => fn ($q) => $q->published()->with(['destination', 'category', 'media'])]);

        $reviews = $trip->reviews()->visible()->with('media')->latest()->limit(6)->get();

        $related = Trip::published()->whereKeyNot($trip->id)
            ->whereHas('destinations', fn ($q) => $q->whereIn('destinations.id', $trip->destinations->modelKeys()))
            ->with(['destinations', 'categories', 'media'])->orderByDesc('is_featured')->limit(3)->get();

        return view('site.trips.show', compact('trip', 'reviews', 'related') + ['active' => 'trips', 'preview' => ! $trip->isPublished()]);
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Category;
use App\Models\Destination;
use App\Queries\ActivityCatalogQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request, ActivityCatalogQuery $catalog): View
    {
        $filters = $catalog->filters($request);

        return view('site.activities.index', [
            'activities' => $catalog->paginate($filters),
            'filters' => $filters,
            'categories' => Category::forActivities()->active()->orderBy('sort_order')->get(),
            'destinations' => Destination::published()->ordered()->whereHas('activities', fn ($q) => $q->published())->get(),
            'active' => 'activities',
        ]);
    }

    public function show(Activity $activity): View
    {
        abort_unless($activity->isPublished() || request()->user()?->can('catalog.view'), 404);

        $activity->load(['destination', 'category', 'media', 'trips' => fn ($q) => $q->published()->with(['destinations', 'categories', 'media'])]);

        return view('site.activities.show', [
            'activity' => $activity,
            'reviews' => $activity->reviews()->visible()->with('media')->latest()->limit(6)->get(),
            'related' => Activity::published()->whereKeyNot($activity->id)
                ->where(fn ($q) => $q->where('destination_id', $activity->destination_id)->orWhere('category_id', $activity->category_id))
                ->with(['destination', 'category', 'media'])->limit(4)->get(),
            'active' => 'activities',
            'preview' => ! $activity->isPublished(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreReviewRequest;
use App\Models\Activity;
use App\Models\Review;
use App\Models\Trip;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $rating = (int) $request->query('rating');

        $reviews = Review::visible()->with(['trip', 'activity', 'media'])
            ->when($rating >= 1 && $rating <= 5, fn ($q) => $q->where('rating', $rating))
            ->orderByDesc('is_featured')->latest()->paginate(12)->withQueryString();

        $breakdown = Review::visible()->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');

        return view('site.reviews', [
            'reviews' => $reviews,
            'rating' => $rating,
            'breakdown' => $breakdown,
            'stats' => ['avg' => round((float) Review::visible()->avg('rating'), 1), 'count' => (int) $breakdown->sum()],
            'trips' => Trip::published()->orderBy('sort_order')->get(['id', 'title']),
            'activities' => Activity::published()->orderBy('sort_order')->get(['id', 'title']),
            'active' => 'reviews',
        ]);
    }

    public function store(StoreReviewRequest $request, ReviewService $reviews): RedirectResponse
    {
        $reviews->submit($request->reviewData(), app()->getLocale(), $request->ip());

        return redirect()->to(lroute('reviews.index').'#write')->with('review', true);
    }
}

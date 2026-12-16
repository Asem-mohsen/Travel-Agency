<?php

namespace App\Observers;

use App\Models\Review;
use App\Services\ReviewService;

/** Keeps each trip's and activity's cached rating in step with its approved reviews. */
class ReviewObserver
{
    public function __construct(private ReviewService $reviews) {}

    public function saved(Review $review): void
    {
        if (! $review->wasChanged(['status', 'rating', 'trip_id', 'activity_id']) && ! $review->wasRecentlyCreated) {
            return;
        }

        $this->refresh($review);
    }

    public function deleted(Review $review): void
    {
        $this->refresh($review);
    }

    public function restored(Review $review): void
    {
        $this->refresh($review);
    }

    private function refresh(Review $review): void
    {
        $this->reviews->refreshRating($review->trip);
        $this->reviews->refreshRating($review->activity);

        foreach (['trip_id' => \App\Models\Trip::class, 'activity_id' => \App\Models\Activity::class] as $column => $model) {
            $previous = $review->getOriginal($column);
            if ($review->wasChanged($column) && $previous) {
                $this->reviews->refreshRating($model::find($previous));
            }
        }
    }
}

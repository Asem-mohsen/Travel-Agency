<?php

namespace App\Services;

use App\Enums\ReviewSource;
use App\Enums\ReviewStatus;
use App\Models\Activity;
use App\Models\Review;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Model;

class ReviewService
{
    /** A review sent from the website. It stays hidden until staff approve it. */
    public function submit(array $data, string $locale, ?string $ip): Review
    {
        return Review::create([
            ...$data,
            'locale' => $locale,
            'source' => ReviewSource::Website,
            'status' => ReviewStatus::Pending,
            'is_featured' => false,
            'ip_address' => $ip,
        ]);
    }

    public function approve(Review $review): void
    {
        $review->update(['status' => ReviewStatus::Approved]);
    }

    public function reject(Review $review): void
    {
        $review->update(['status' => ReviewStatus::Rejected, 'is_featured' => false]);
    }

    /** Recomputes the cached rating on the trip or activity a review belongs to. */
    public function refreshRating(?Model $subject): void
    {
        if (! $subject instanceof Trip && ! $subject instanceof Activity) {
            return;
        }

        $approved = $subject->reviews()->where('status', ReviewStatus::Approved);

        $subject->forceFill([
            'rating_avg' => round((float) $approved->avg('rating'), 2),
            'reviews_count' => $approved->count(),
        ])->saveQuietly();
    }
}

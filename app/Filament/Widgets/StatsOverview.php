<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Enums\PublishStatus;
use App\Enums\ReviewStatus;
use App\Enums\TripRequestStatus;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Trip;
use App\Models\TripRequest;
use App\Support\Permissions;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $stats = [];

        if ($user->can(Permissions::SALES_VIEW)) {
            $bookings = Booking::query()->visibleTo($user);
            $thisMonth = (clone $bookings)->where('created_at', '>=', now()->startOfMonth())->count();
            $lastMonth = (clone $bookings)->whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

            $stats[] = Stat::make('Bookings this month', $thisMonth)
                ->description($lastMonth ? (($thisMonth >= $lastMonth ? '+' : '').($thisMonth - $lastMonth).' vs last month') : 'No bookings last month')
                ->color($thisMonth >= $lastMonth ? 'success' : 'warning')
                ->chart($this->dailyCounts($bookings));
            $stats[] = Stat::make('New, not contacted', (clone $bookings)->where('status', BookingStatus::New)->count())->color('info');
            $stats[] = Stat::make('Pending', (clone $bookings)->where('status', BookingStatus::Pending)->count())->color('warning');
            $stats[] = Stat::make('Confirmed', (clone $bookings)->where('status', BookingStatus::Confirmed)->count())->color('success');
            $stats[] = Stat::make('Open trip requests', TripRequest::query()->visibleTo($user)
                ->whereIn('status', [TripRequestStatus::New, TripRequestStatus::Contacted, TripRequestStatus::ProposalSent])->count());
        }

        if ($user->can(Permissions::CATALOG_VIEW)) {
            $stats[] = Stat::make('Published trips', Trip::where('status', PublishStatus::Published)->count())
                ->description(Trip::where('status', PublishStatus::Draft)->count().' drafts');
            $stats[] = Stat::make('Published activities', Activity::where('status', PublishStatus::Published)->count());
        }

        if ($user->can(Permissions::REVIEWS_VIEW)) {
            $stats[] = Stat::make('Reviews to moderate', Review::where('status', ReviewStatus::Pending)->count())
                ->description('Average rating '.number_format((float) Review::visible()->avg('rating'), 1))
                ->color('warning');
        }

        return $stats;
    }

    /** @return list<int> bookings per day over the last 14 days */
    private function dailyCounts($query): array
    {
        $counts = (clone $query)->where('created_at', '>=', now()->subDays(13)->startOfDay())->get(['created_at'])
            ->countBy(fn ($b) => $b->created_at->toDateString());

        return collect(range(13, 0))->map(fn ($d) => $counts[now()->subDays($d)->toDateString()] ?? 0)->all();
    }
}

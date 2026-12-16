<?php

namespace App\Filament\Widgets;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Support\Permissions;
use Filament\Widgets\ChartWidget;

/** Bookings received per month for the last six months, split into confirmed and the rest. */
class BookingsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Bookings per month';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    public static function canView(): bool
    {
        return auth()->user()->can(Permissions::SALES_VIEW);
    }

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($m) => now()->startOfMonth()->subMonthsNoOverflow($m));
        $bookings = Booking::query()->visibleTo(auth()->user())
            ->where('created_at', '>=', $months->first())
            ->get(['created_at', 'status']);

        $count = fn (bool $confirmed) => $months->map(fn ($month) => $bookings
            ->filter(fn ($b) => $b->created_at->isSameMonth($month)
                && in_array($b->status, [BookingStatus::Confirmed, BookingStatus::Completed], true) === $confirmed)
            ->count())->all();

        return [
            'datasets' => [
                ['label' => 'Confirmed or completed', 'data' => $count(true), 'backgroundColor' => '#163A38', 'stack' => 'b'],
                ['label' => 'Other requests', 'data' => $count(false), 'backgroundColor' => '#D8C9A8', 'stack' => 'b'],
            ],
            'labels' => $months->map->format('M Y')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return ['scales' => ['x' => ['stacked' => true], 'y' => ['stacked' => true, 'ticks' => ['precision' => 0]]]];
    }
}

<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use App\Support\Permissions;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestBookings extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest booking requests';

    public static function canView(): bool
    {
        return auth()->user()->can(Permissions::SALES_VIEW);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Booking::query()->visibleTo(auth()->user())->with(['bookable', 'assignee'])->latest()->limit(8))
            ->paginated(false)
            ->columns([
                TextColumn::make('reference')->weight('bold'),
                TextColumn::make('customer_name')->label('Customer'),
                TextColumn::make('bookable.title')->label('Trip / activity')->limit(40)
                    ->getStateUsing(fn (Booking $r) => $r->bookable?->getTranslation('title', 'en')),
                TextColumn::make('preferred_date')->label('Date')->date('d M Y')->placeholder('Flexible'),
                TextColumn::make('status')->badge(),
                TextColumn::make('assignee.name')->label('Owner')->placeholder('Unassigned'),
                TextColumn::make('created_at')->label('Received')->since(),
            ])
            ->recordActions([Action::make('open')->url(fn (Booking $r) => BookingResource::getUrl('view', ['record' => $r]))]);
    }
}

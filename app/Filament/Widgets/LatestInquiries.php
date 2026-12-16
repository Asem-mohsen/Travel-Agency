<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\TripRequest;
use App\Support\Permissions;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestInquiries extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest trip requests';

    public static function canView(): bool
    {
        return auth()->user()->can(Permissions::SALES_VIEW);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => TripRequest::query()->visibleTo(auth()->user())->with('destinations')->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('reference')->weight('bold'),
                TextColumn::make('name')->label('Customer'),
                TextColumn::make('destinations.name')->label('Where')->badge()->limitList(3),
                TextColumn::make('arrival_date')->label('Arrives')->date('d M Y'),
                TextColumn::make('budget_range')->label('Budget'),
                TextColumn::make('status')->badge(),
                TextColumn::make('created_at')->label('Received')->since(),
            ])
            ->recordActions([Action::make('open')->url(fn (TripRequest $r) => TripRequestResource::getUrl('view', ['record' => $r]))]);
    }
}

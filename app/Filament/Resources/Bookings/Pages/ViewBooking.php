<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Enums\BookingStatus;
use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Support\SalesActions;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    public function getTitle(): string
    {
        return 'Booking '.$this->getRecord()->reference;
    }

    protected function getHeaderActions(): array
    {
        return [
            SalesActions::changeStatus(BookingStatus::class),
            SalesActions::assign(),
            SalesActions::whatsApp(),
            SalesActions::email('Your booking'),
            ActionGroup::make([DeleteAction::make(), RestoreAction::make()]),
        ];
    }
}

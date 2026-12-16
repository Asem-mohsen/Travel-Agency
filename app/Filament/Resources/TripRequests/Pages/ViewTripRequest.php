<?php

namespace App\Filament\Resources\TripRequests\Pages;

use App\Enums\TripRequestStatus;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Filament\Support\SalesActions;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewTripRequest extends ViewRecord
{
    protected static string $resource = TripRequestResource::class;

    public function getTitle(): string
    {
        return 'Trip request '.$this->getRecord()->reference;
    }

    protected function getHeaderActions(): array
    {
        return [
            SalesActions::changeStatus(TripRequestStatus::class),
            Action::make('followUp')->label('Set follow-up')->icon(Heroicon::OutlinedBellAlert)->color('gray')
                ->authorize(fn () => auth()->user()->can('update', $this->getRecord()))
                ->fillForm(fn () => ['next_follow_up_at' => $this->getRecord()->next_follow_up_at])
                ->schema([DateTimePicker::make('next_follow_up_at')->label('Follow up on')->native(false)->minDate(now())])
                ->action(fn (array $data) => $this->getRecord()->update($data)),
            SalesActions::assign(),
            SalesActions::whatsApp(),
            SalesActions::email('Your trip to Egypt'),
            ActionGroup::make([DeleteAction::make(), RestoreAction::make()]),
        ];
    }
}

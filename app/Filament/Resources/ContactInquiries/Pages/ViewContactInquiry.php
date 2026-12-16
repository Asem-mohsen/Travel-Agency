<?php

namespace App\Filament\Resources\ContactInquiries\Pages;

use App\Enums\InquiryStatus;
use App\Filament\Resources\ContactInquiries\ContactInquiryResource;
use App\Filament\Support\SalesActions;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\ViewRecord;

class ViewContactInquiry extends ViewRecord
{
    protected static string $resource = ContactInquiryResource::class;

    public function getTitle(): string
    {
        return 'Message '.$this->getRecord()->reference;
    }

    protected function getHeaderActions(): array
    {
        return [
            SalesActions::changeStatus(InquiryStatus::class),
            SalesActions::assign(),
            SalesActions::whatsApp(),
            SalesActions::email('Re: your message'),
            ActionGroup::make([DeleteAction::make(), RestoreAction::make()]),
        ];
    }
}

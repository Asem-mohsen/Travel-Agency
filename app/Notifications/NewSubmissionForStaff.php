<?php

namespace App\Notifications;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\ContactInquiries\ContactInquiryResource;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\TripRequest;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSubmissionForStaff extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking|TripRequest|ContactInquiry $submission, public bool $databaseOnly = false) {}

    public function via(object $notifiable): array
    {
        return $this->databaseOnly ? ['database'] : ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $s = $this->submission;
        $mail = (new MailMessage)
            ->subject($this->title())
            ->greeting($this->title())
            ->line('Name: '.($s->customer_name ?? $s->name))
            ->line('Email: '.$s->email)
            ->line('Phone: '.($s->phone ?? '—'));

        match (true) {
            $s instanceof Booking => $mail
                ->line('For: '.$s->bookable?->getTranslation('title', 'en'))
                ->line('Travellers: '.$s->adults.' adults, '.$s->children.' children')
                ->line('Date: '.($s->preferred_date?->toFormattedDateString() ?? 'flexible')),
            $s instanceof TripRequest => $mail
                ->line('Dates: '.$s->arrival_date->toFormattedDateString().' – '.$s->departure_date->toFormattedDateString())
                ->line('Travellers: '.$s->adults.' adults, '.$s->children.' children')
                ->line('Budget: '.$s->budget_range->getLabel()),
            default => $mail->line('Message: '.str($s->message)->limit(500)),
        };

        return $mail->action('Open in the admin panel', $this->url());
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title($this->title())
            ->body(($this->submission->customer_name ?? $this->submission->name).' · '.$this->submission->email)
            ->icon('heroicon-o-inbox-arrow-down')
            ->actions([Action::make('open')->button()->url($this->url())->markAsRead()])
            ->getDatabaseMessage();
    }

    private function title(): string
    {
        return match (true) {
            $this->submission instanceof Booking => 'New booking request '.$this->submission->reference,
            $this->submission instanceof TripRequest => 'New trip request '.$this->submission->reference,
            default => 'New message '.$this->submission->reference,
        };
    }

    private function url(): string
    {
        return match (true) {
            $this->submission instanceof Booking => BookingResource::getUrl('view', ['record' => $this->submission]),
            $this->submission instanceof TripRequest => TripRequestResource::getUrl('view', ['record' => $this->submission]),
            default => ContactInquiryResource::getUrl('view', ['record' => $this->submission]),
        };
    }
}

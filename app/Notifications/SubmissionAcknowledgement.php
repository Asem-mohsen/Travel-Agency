<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\ContactInquiry;
use App\Models\TripRequest;
use App\Settings\ContactSettings;
use App\Settings\GeneralSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Receipt for the customer, in the language they used on the site. */
class SubmissionAcknowledgement extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking|TripRequest|ContactInquiry $submission) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $brand = app(GeneralSettings::class)->brand_name;
        $contact = app(ContactSettings::class);
        $kind = match (true) {
            $this->submission instanceof Booking => 'booking',
            $this->submission instanceof TripRequest => 'trip_request',
            default => 'inquiry',
        };

        return (new MailMessage)
            ->subject(__("mail.ack.subject.{$kind}", ['brand' => $brand, 'reference' => $this->submission->reference]))
            ->greeting(__('mail.ack.greeting', ['name' => str($this->submission->customer_name ?? $this->submission->name)->before(' ')]))
            ->line(__("mail.ack.body.{$kind}"))
            ->line(__('mail.ack.reference', ['reference' => $this->submission->reference]))
            ->line(__('mail.ack.no_payment'))
            ->action(__('mail.ack.whatsapp'), $contact->whatsappUrl($this->submission->reference))
            ->salutation(__('mail.ack.signoff', ['brand' => $brand]));
    }
}

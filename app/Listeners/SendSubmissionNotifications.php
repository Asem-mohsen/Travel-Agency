<?php

namespace App\Listeners;

use App\Events\SubmissionReceived;
use App\Models\User;
use App\Notifications\NewSubmissionForStaff;
use App\Notifications\SubmissionAcknowledgement;
use App\Settings\ContactSettings;
use App\Support\Permissions;
use Illuminate\Support\Facades\Notification;

/** Alerts the sales inbox and staff in the panel, and sends the customer a receipt in their language. */
class SendSubmissionNotifications
{
    public function __construct(private ContactSettings $contact) {}

    public function handle(SubmissionReceived $event): void
    {
        $submission = $event->submission;

        if (filled($this->contact->notifications_email)) {
            Notification::route('mail', $this->contact->notifications_email)->notify(new NewSubmissionForStaff($submission));
        }

        $staff = User::query()->where('is_active', true)
            ->permission(Permissions::SALES_VIEW_ALL)
            ->get()
            ->merge(User::role(Permissions::ROLE_SUPER_ADMIN)->where('is_active', true)->get())
            ->unique('id');
        Notification::send($staff, new NewSubmissionForStaff($submission, databaseOnly: true));

        Notification::route('mail', $submission->email)
            ->notify((new SubmissionAcknowledgement($submission))->locale($submission->locale));
    }
}

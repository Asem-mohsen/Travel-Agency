<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Models\NewsletterSubscriber;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageNewsletterSubscribers extends ManageRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')->label('Export CSV')->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->action(fn (): StreamedResponse => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['email', 'language', 'subscribed_at']);
                    NewsletterSubscriber::whereNull('unsubscribed_at')->orderBy('id')->each(
                        fn ($s) => fputcsv($out, [$s->email, $s->locale, $s->created_at->toDateString()])
                    );
                    fclose($out);
                }, 'newsletter-subscribers-'.now()->format('Y-m-d').'.csv')),
        ];
    }
}

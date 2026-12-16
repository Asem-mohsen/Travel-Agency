<?php

namespace App\Filament\Support;

use App\Models\User;
use App\Settings\GeneralSettings;
use App\Support\Permissions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Database\Eloquent\Model;

/** Header actions and columns shared by bookings, trip requests and inquiries. */
class SalesActions
{
    /** @param class-string<\BackedEnum> $statusEnum */
    public static function changeStatus(string $statusEnum): Action
    {
        return Action::make('changeStatus')
            ->label('Change status')
            ->icon(Heroicon::OutlinedArrowPath)
            ->authorize(fn (Model $record) => auth()->user()->can('update', $record))
            ->fillForm(fn (Model $record) => ['status' => $record->status])
            ->schema([Select::make('status')->options($statusEnum)->required()])
            ->action(function (Model $record, array $data) {
                $record->update(['status' => $data['status']]);
                Notification::make()->title('Status updated')->success()->send();
            });
    }

    public static function assign(): Action
    {
        return Action::make('assign')
            ->label('Assign')
            ->icon(Heroicon::OutlinedUserCircle)
            ->color('gray')
            ->visible(fn () => auth()->user()->can(Permissions::SALES_ASSIGN))
            ->fillForm(fn (Model $record) => ['assigned_to' => $record->assigned_to])
            ->schema([Select::make('assigned_to')->label('Owner')->options(fn () => self::staffOptions())->searchable()->placeholder('Nobody')])
            ->action(fn (Model $record, array $data) => $record->update(['assigned_to' => $data['assigned_to']]));
    }

    public static function email(string $subject): Action
    {
        return Action::make('email')
            ->icon(Heroicon::OutlinedEnvelope)
            ->color('gray')
            ->url(fn (Model $record) => 'mailto:'.$record->email.'?subject='.rawurlencode($subject.' '.$record->reference));
    }

    public static function whatsApp(): Action
    {
        return Action::make('whatsapp')
            ->label('WhatsApp')
            ->icon(Heroicon::OutlinedChatBubbleLeftRight)
            ->color('success')
            ->visible(fn (Model $record) => filled($record->phone))
            ->url(fn (Model $record) => 'https://wa.me/'.preg_replace('/\D+/', '', $record->phone)
                .'?text='.rawurlencode('Hello '.str($record->customer_name ?? $record->name)->before(' ').', this is '.app(GeneralSettings::class)->brand_name.' about your request '.$record->reference.'.'), shouldOpenInNewTab: true);
    }

    public static function assigneeColumn(): SelectColumn
    {
        return SelectColumn::make('assigned_to')
            ->label('Owner')
            ->options(fn () => self::staffOptions())
            ->placeholder('Unassigned')
            ->disabled(fn () => ! auth()->user()->can(Permissions::SALES_ASSIGN));
    }

    /** @param class-string<\BackedEnum> $statusEnum */
    public static function statusColumn(string $statusEnum): SelectColumn
    {
        return SelectColumn::make('status')
            ->options($statusEnum)
            ->selectablePlaceholder(false)
            ->disabled(fn (Model $record) => ! auth()->user()->can('update', $record));
    }

    /** @return array<int, string> */
    public static function staffOptions(): array
    {
        return User::query()->where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->whereIn('name', [Permissions::ROLE_SUPER_ADMIN, Permissions::ROLE_MANAGER, Permissions::ROLE_SALES_AGENT]))
            ->orderBy('name')->pluck('name', 'id')->all();
    }
}

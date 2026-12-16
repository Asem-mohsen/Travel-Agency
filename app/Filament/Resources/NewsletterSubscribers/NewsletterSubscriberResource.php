<?php

namespace App\Filament\Resources\NewsletterSubscribers;

use App\Filament\Resources\NewsletterSubscribers\Pages\ManageNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class NewsletterSubscriberResource extends Resource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Newsletter';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('locale')->label('Language')->badge(),
                TextColumn::make('created_at')->label('Subscribed')->date('d M Y')->sortable(),
                TextColumn::make('unsubscribed_at')->label('Unsubscribed')->date('d M Y')->placeholder('—'),
            ])
            ->filters([
                TernaryFilter::make('active')->label('Subscribed')->queries(
                    true: fn (Builder $query) => $query->whereNull('unsubscribed_at'),
                    false: fn (Builder $query) => $query->whereNotNull('unsubscribed_at'),
                ),
            ])
            ->recordActions([
                Action::make('unsubscribe')->icon(Heroicon::OutlinedNoSymbol)->color('danger')->requiresConfirmation()
                    ->visible(fn (NewsletterSubscriber $r) => $r->unsubscribed_at === null && auth()->user()->can('update', $r))
                    ->action(fn (NewsletterSubscriber $r) => $r->update(['unsubscribed_at' => now()])),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageNewsletterSubscribers::route('/')];
    }
}

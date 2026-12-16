<?php

namespace App\Filament\Resources\TripRequests;

use App\Enums\TripRequestStatus;
use App\Filament\RelationManagers\HistoryRelationManager;
use App\Filament\RelationManagers\InternalNotesRelationManager;
use App\Filament\Resources\TripRequests\Pages\ListTripRequests;
use App\Filament\Resources\TripRequests\Pages\ViewTripRequest;
use App\Filament\Support\SalesActions;
use App\Models\TripRequest;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class TripRequestResource extends Resource
{
    protected static ?string $model = TripRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Trip requests';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])->visibleTo(auth()->user());
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()->whereNull('deleted_at')->where('status', TripRequestStatus::New)->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Trip')->columnSpan(2)->columns(2)->schema([
                TextEntry::make('destinations.name')->label('Destinations')->badge()->columnSpanFull(),
                TextEntry::make('other_destinations')->placeholder('—')->columnSpanFull(),
                TextEntry::make('experiences')->badge()->placeholder('—')->columnSpanFull(),
                TextEntry::make('arrival_date')->date('l j F Y'),
                TextEntry::make('departure_date')->date('l j F Y')->helperText(fn (TripRequest $record) => $record->nights().' nights'),
                TextEntry::make('adults'),
                TextEntry::make('children'),
                TextEntry::make('budget_range')->label('Budget per person'),
                TextEntry::make('accommodation')->placeholder('No preference'),
                TextEntry::make('requirements')->label('Special requirements')->columnSpanFull()->placeholder('None'),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('assignee.name')->label('Owner')->placeholder('Unassigned'),
                    TextEntry::make('next_follow_up_at')->label('Next follow-up')->dateTime('d M Y, H:i')->placeholder('Not set'),
                    TextEntry::make('created_at')->label('Received')->dateTime('d M Y, H:i'),
                ]),
                Section::make('Customer')->schema([
                    TextEntry::make('name'),
                    TextEntry::make('email')->copyable(),
                    TextEntry::make('phone')->copyable(),
                    TextEntry::make('locale')->label('Language')->formatStateUsing(fn ($state) => $state === 'ar' ? 'Arabic' : 'English'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['destinations', 'assignee']))
            ->columns([
                TextColumn::make('reference')->searchable()->weight('bold'),
                TextColumn::make('name')->label('Customer')->searchable(['name', 'email', 'phone'])->description(fn (TripRequest $r) => $r->email),
                TextColumn::make('destinations.name')->label('Where')->badge()->limitList(3),
                TextColumn::make('arrival_date')->label('Arrives')->date('d M Y')->sortable(),
                TextColumn::make('budget_range')->label('Budget'),
                SalesActions::statusColumn(TripRequestStatus::class),
                SalesActions::assigneeColumn(),
                TextColumn::make('next_follow_up_at')->label('Follow up')->date('d M')->sortable()
                    ->color(fn (TripRequest $r) => $r->next_follow_up_at?->isPast() ? 'danger' : null),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(TripRequestStatus::class)->multiple(),
                SelectFilter::make('assigned_to')->label('Owner')->options(fn () => SalesActions::staffOptions()),
                Filter::make('follow_up_due')->label('Follow-up due')->toggle()
                    ->query(fn (Builder $query) => $query->where('next_follow_up_at', '<=', now())),
                TrashedFilter::make(),
            ])
            ->recordActions([ViewAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make(), RestoreBulkAction::make()])]);
    }

    public static function getRelations(): array
    {
        return [InternalNotesRelationManager::class, HistoryRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTripRequests::route('/'),
            'view' => ViewTripRequest::route('/{record}'),
        ];
    }
}

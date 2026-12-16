<?php

namespace App\Filament\Resources\Bookings;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Filament\RelationManagers\HistoryRelationManager;
use App\Filament\RelationManagers\InternalNotesRelationManager;
use App\Filament\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Filament\Resources\Bookings\Pages\ViewBooking;
use App\Filament\Support\SalesActions;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Trip;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MorphToSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reference';

    /** Agents only ever see bookings assigned to them or still unassigned. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([SoftDeletingScope::class])
            ->visibleTo(auth()->user());
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()->whereNull('deleted_at')->where('status', BookingStatus::New)->count();

        return $count ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    /** Staff record phone or WhatsApp bookings here; website bookings arrive by themselves. */
    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            MorphToSelect::make('bookable')->label('Trip or activity')->required()->searchable()->preload()->columnSpanFull()
                ->types([
                    MorphToSelect\Type::make(Trip::class)->titleAttribute('slug')->getOptionLabelFromRecordUsing(fn (Trip $r) => $r->getTranslation('title', 'en')),
                    MorphToSelect\Type::make(Activity::class)->titleAttribute('slug')->getOptionLabelFromRecordUsing(fn (Activity $r) => $r->getTranslation('title', 'en')),
                ]),
            TextInput::make('customer_name')->required()->maxLength(120),
            TextInput::make('email')->email()->required(),
            TextInput::make('phone')->tel()->required()->maxLength(32),
            TextInput::make('country')->maxLength(80),
            TextInput::make('adults')->numeric()->minValue(1)->maxValue(50)->default(2)->required(),
            TextInput::make('children')->numeric()->minValue(0)->maxValue(50)->default(0),
            DatePicker::make('preferred_date')->native(false)->afterOrEqual('today'),
            Select::make('source')->options(BookingSource::class)->default(BookingSource::Admin)->required(),
            Textarea::make('notes')->label('Customer notes')->rows(3)->columnSpanFull(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Request')->columnSpan(2)->columns(2)->schema([
                TextEntry::make('bookable_title')->label('Trip or activity')->columnSpanFull()
                    ->state(fn (Booking $record) => $record->bookable?->getTranslation('title', 'en'))
                    ->url(fn (Booking $record) => $record->bookable instanceof Trip
                        ? route('filament.admin.resources.trips.edit', $record->bookable)
                        : ($record->bookable ? route('filament.admin.resources.activities.edit', $record->bookable) : null)),
                TextEntry::make('preferred_date')->date('l j F Y')->placeholder('Flexible'),
                TextEntry::make('departure.starts_on')->label('Listed departure')->date('j M Y')->placeholder('—'),
                TextEntry::make('adults'),
                TextEntry::make('children'),
                TextEntry::make('estimated_total')->money(fn (Booking $record) => $record->currency)->helperText('Estimate at the listed price; the final price is confirmed by staff.'),
                TextEntry::make('source')->badge(),
                TextEntry::make('notes')->label('Customer notes')->columnSpanFull()->placeholder('None'),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Status')->schema([
                    TextEntry::make('status')->badge(),
                    TextEntry::make('assignee.name')->label('Owner')->placeholder('Unassigned'),
                    TextEntry::make('created_at')->label('Received')->dateTime('d M Y, H:i'),
                ]),
                Section::make('Customer')->schema([
                    TextEntry::make('customer_name')->label('Name'),
                    TextEntry::make('email')->copyable(),
                    TextEntry::make('phone')->copyable(),
                    TextEntry::make('country')->placeholder('—'),
                    TextEntry::make('locale')->label('Language')->formatStateUsing(fn ($state) => $state === 'ar' ? 'Arabic' : 'English'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['bookable', 'assignee']))
            ->columns([
                TextColumn::make('reference')->searchable()->weight('bold')->copyable(),
                TextColumn::make('customer_name')->label('Customer')->searchable(['customer_name', 'email', 'phone'])
                    ->description(fn (Booking $record) => $record->email),
                TextColumn::make('bookable.title')->label('Trip / activity')->limit(36)->wrap()
                    ->getStateUsing(fn (Booking $record) => $record->bookable?->getTranslation('title', 'en')),
                TextColumn::make('travelers')->label('Pax')->getStateUsing(fn (Booking $record) => $record->adults.($record->children ? ' + '.$record->children : '')),
                TextColumn::make('preferred_date')->label('Date')->date('d M Y')->sortable()->placeholder('Flexible'),
                SalesActions::statusColumn(BookingStatus::class),
                SalesActions::assigneeColumn(),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('bookable_type')->label('Kind')->options(['trip' => 'Trips', 'activity' => 'Activities']),
                SelectFilter::make('assigned_to')->label('Owner')->options(fn () => SalesActions::staffOptions()),
                Filter::make('unassigned')->query(fn (Builder $query) => $query->whereNull('assigned_to'))->toggle(),
                Filter::make('preferred_date')->schema([
                    DatePicker::make('from')->native(false),
                    DatePicker::make('until')->native(false),
                ])->query(fn (Builder $query, array $data) => $query
                    ->when($data['from'] ?? null, fn (Builder $query, $date) => $query->whereDate('preferred_date', '>=', $date))
                    ->when($data['until'] ?? null, fn (Builder $query, $date) => $query->whereDate('preferred_date', '<=', $date))),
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
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'view' => ViewBooking::route('/{record}'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Trips;

use App\Enums\BookingMode;
use App\Enums\DepartureStatus;
use App\Enums\InclusionType;
use App\Enums\PriceBasis;
use App\Enums\PublishStatus;
use App\Filament\Resources\Trips\Pages\CreateTrip;
use App\Filament\Resources\Trips\Pages\EditTrip;
use App\Filament\Resources\Trips\Pages\ListTrips;
use App\Filament\Support\Bilingual;
use App\Filament\Support\Columns;
use App\Models\Category;
use App\Models\Trip;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use UnitEnum;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeEuropeAfrica;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Tabs::make()->columnSpan(2)->persistTabInQueryString()->tabs([
                Tab::make('Content')->icon(Heroicon::OutlinedDocumentText)->schema([
                    Bilingual::text('title', 'Title', required: true, max: 160, fillsSlug: true),
                    Columns::slug(),
                    Bilingual::textarea('summary', 'Card summary', required: true, rows: 2, helper: 'One sentence shown on trip cards.'),
                    Bilingual::textarea('overview', 'Overview', rows: 5),
                    Bilingual::textarea('highlights', 'Highlights', rows: 5, helper: 'One highlight per line.'),
                ]),
                Tab::make('Itinerary')->icon(Heroicon::OutlinedListBullet)->schema([
                    Repeater::make('itineraryDays')
                        ->hiddenLabel()
                        ->relationship()
                        ->orderColumn('day_number')
                        ->itemLabel(fn (array $state): string => $state['title']['en'] ?? 'New day')
                        ->collapsible()
                        ->cloneable()
                        ->addActionLabel('Add day')
                        ->schema([
                            Bilingual::text('title', 'Title', required: true, max: 160),
                            Bilingual::text('location', 'Location', max: 120),
                            Bilingual::textarea('description', 'What happens', rows: 3),
                            CheckboxList::make('meals')->options(['breakfast' => 'Breakfast', 'lunch' => 'Lunch', 'dinner' => 'Dinner'])->columns(3),
                        ]),
                ]),
                Tab::make('Included')->icon(Heroicon::OutlinedCheckCircle)->schema([
                    Repeater::make('inclusions')
                        ->hiddenLabel()
                        ->relationship()
                        ->orderColumn('sort_order')
                        ->columns(1)
                        ->addActionLabel('Add item')
                        ->itemLabel(fn (array $state): string => ((($state['type'] ?? null) instanceof InclusionType ? $state['type'] : InclusionType::tryFrom((string) ($state['type'] ?? '')))?->getLabel() ?? '').' · '.($state['text']['en'] ?? ''))
                        ->collapsible()
                        ->schema([
                            Select::make('type')->options(InclusionType::class)->required()->default(InclusionType::Included),
                            Bilingual::text('text', 'Item', required: true),
                        ]),
                ]),
                Tab::make('Pricing & dates')->icon(Heroicon::OutlinedCurrencyDollar)->schema([
                    Grid::make(3)->schema([
                        TextInput::make('duration_days')->label('Days')->numeric()->minValue(1)->maxValue(60)->required(),
                        TextInput::make('duration_nights')->label('Nights')->numeric()->minValue(0)->maxValue(60)->default(0),
                        TextInput::make('max_group_size')->label('Max group size')->numeric()->minValue(1),
                        TextInput::make('price')->numeric()->minValue(0)->required()->prefix('$'),
                        TextInput::make('discount_price')->label('Sale price')->numeric()->minValue(0)->lt('price')->prefix('$')
                            ->helperText('Leave empty when there is no offer.'),
                        Select::make('currency')->options(['USD' => 'USD', 'EUR' => 'EUR', 'EGP' => 'EGP'])->default('USD')->required(),
                        Select::make('price_basis')->options(PriceBasis::class)->default(PriceBasis::PerPerson)->required(),
                        Select::make('booking_mode')->options(BookingMode::class)->default(BookingMode::OnRequest)->required()->live()
                            ->helperText('Fixed dates shows the departures below as choices on the trip page.'),
                        Toggle::make('private_available')->label('Private departures available')->default(true)->inline(false),
                    ]),
                    Repeater::make('departures')
                        ->relationship()
                        ->visible(fn ($get) => $get('booking_mode') === BookingMode::FixedDates || $get('booking_mode') === BookingMode::FixedDates->value)
                        ->defaultItems(0)
                        ->addActionLabel('Add departure')
                        ->columns(5)
                        ->schema([
                            DatePicker::make('starts_on')->required()->native(false),
                            DatePicker::make('ends_on')->native(false)->afterOrEqual('starts_on'),
                            TextInput::make('seats_left')->numeric()->minValue(0),
                            TextInput::make('price_override')->label('Price for this date')->numeric()->prefix('$'),
                            Select::make('status')->options(DepartureStatus::class)->default(DepartureStatus::Open)->required(),
                        ]),
                ]),
                Tab::make('Meeting & info')->icon(Heroicon::OutlinedMapPin)->schema([
                    Bilingual::text('meeting_point', 'Meeting point'),
                    Grid::make(2)->schema([
                        TextInput::make('meeting_lat')->label('Latitude')->numeric()->minValue(-90)->maxValue(90),
                        TextInput::make('meeting_lng')->label('Longitude')->numeric()->minValue(-180)->maxValue(180),
                    ]),
                    Bilingual::textarea('important_info', 'Important information', rows: 5, helper: 'One point per line.'),
                ]),
                Tab::make('Images')->icon(Heroicon::OutlinedPhoto)->schema([
                    SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->maxSize(8192)
                        ->helperText('Shown on cards and as the page header. Landscape, at least 1600 px wide.'),
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->maxSize(8192)->maxFiles(20)->panelLayout('grid'),
                ]),
                Tab::make('SEO')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    Bilingual::text('meta_title', 'Meta title', max: 70),
                    Bilingual::textarea('meta_description', 'Meta description', rows: 2, helper: 'About 155 characters. Leave empty to use the card summary.'),
                ]),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Publishing')->schema([
                    Select::make('status')->options(PublishStatus::class)->default(PublishStatus::Draft)->required(),
                    DateTimePicker::make('published_at')->native(false)->helperText('Leave empty to publish now. A future date schedules it.'),
                    Toggle::make('is_featured')->label('Feature on homepage'),
                ]),
                Section::make('Where and what')->schema([
                    Select::make('destinations')->relationship('destinations', 'name')
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', 'en'))
                        ->multiple()->preload()->required(),
                    Select::make('categories')->relationship('categories', 'name', fn (Builder $query) => $query->forTrips())
                        ->getOptionLabelFromRecordUsing(fn (Category $record) => $record->getTranslation('name', 'en'))
                        ->multiple()->preload()->required(),
                    Select::make('activities')->label('Suggested activities')->relationship('activities', 'title')
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('title', 'en'))
                        ->multiple()->preload()->maxItems(6),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['destinations', 'media']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square()->label(''),
                Columns::translated('title', 'Trip')->wrap(),
                TextColumn::make('destinations.name')->label('Destinations')->badge()->limitList(2)
                    ->formatStateUsing(fn ($state) => is_array($state) ? ($state['en'] ?? '') : $state),
                TextColumn::make('duration_days')->label('Days')->sortable(),
                TextColumn::make('price')->money(fn (Trip $record) => $record->currency)->sortable()
                    ->description(fn (Trip $record) => $record->discount_price ? 'Sale: '.number_format((float) $record->discount_price) : null),
                TextColumn::make('status')->badge(),
                ToggleColumn::make('is_featured')->label('Featured'),
                TextColumn::make('rating_avg')->label('Rating')->formatStateUsing(fn (Trip $record) => $record->reviews_count ? $record->rating_avg.' ('.$record->reviews_count.')' : '—')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->since()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options(PublishStatus::class),
                SelectFilter::make('destinations')->relationship('destinations', 'slug')->multiple()->preload(),
                SelectFilter::make('categories')->relationship('categories', 'slug', fn (Builder $query) => $query->forTrips())->multiple()->preload(),
                TernaryFilter::make('is_featured')->label('Featured'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('preview')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (Trip $record) => route('trips.show', ['trip' => $record]), shouldOpenInNewTab: true)
                    ->visible(fn (Trip $record) => $record->isPublished()),
                ReplicateAction::make()->label('Duplicate')
                    ->excludeAttributes(['rating_avg', 'reviews_count', 'published_at'])
                    ->mutateRecordDataUsing(function (array $data): array {
                        $data['slug'] = $data['slug'].'-copy-'.Str::lower(Str::random(4));
                        $data['status'] = PublishStatus::Draft;
                        $data['is_featured'] = false;

                        return $data;
                    })
                    ->after(function (Trip $replica, Trip $record) {
                        $replica->destinations()->sync($record->destinations->pluck('id'));
                        $replica->categories()->sync($record->categories->pluck('id'));
                        foreach ($record->itineraryDays as $day) {
                            $replica->itineraryDays()->create([
                                'day_number' => $day->day_number,
                                'meals' => $day->meals,
                                ...collect(['title', 'location', 'description', 'overnight'])->mapWithKeys(fn ($attr) => [$attr => $day->getTranslations($attr)])->all(),
                            ]);
                        }
                        foreach ($record->inclusions as $item) {
                            $replica->inclusions()->create(['type' => $item->type, 'text' => $item->getTranslations('text'), 'sort_order' => $item->sort_order]);
                        }
                    }),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')->icon(Heroicon::OutlinedCheck)->visible(fn () => auth()->user()->can('create', Trip::class))
                        ->action(fn (Collection $records) => $records->each->update(['status' => PublishStatus::Published])),
                    BulkAction::make('unpublish')->icon(Heroicon::OutlinedNoSymbol)->visible(fn () => auth()->user()->can('create', Trip::class))
                        ->action(fn (Collection $records) => $records->each->update(['status' => PublishStatus::Draft])),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['slug'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrips::route('/'),
            'create' => CreateTrip::route('/create'),
            'edit' => EditTrip::route('/{record}/edit'),
        ];
    }
}

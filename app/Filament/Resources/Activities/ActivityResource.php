<?php

namespace App\Filament\Resources\Activities;

use App\Enums\PublishStatus;
use App\Filament\Resources\Activities\Pages\CreateActivity;
use App\Filament\Resources\Activities\Pages\EditActivity;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Support\Bilingual;
use App\Filament\Support\Columns;
use App\Models\Activity;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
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
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Tabs::make()->columnSpan(2)->persistTabInQueryString()->tabs([
                Tab::make('Content')->icon(Heroicon::OutlinedDocumentText)->schema([
                    Bilingual::text('title', 'Title', required: true, max: 160, fillsSlug: true),
                    Columns::slug(),
                    Bilingual::textarea('summary', 'Card summary', required: true, rows: 2),
                    Bilingual::textarea('description', 'Description', rows: 5),
                ]),
                Tab::make('Details')->icon(Heroicon::OutlinedClipboardDocumentList)->schema([
                    Grid::make(3)->schema([
                        TextInput::make('price')->numeric()->minValue(0)->required()->prefix('$'),
                        TextInput::make('discount_price')->label('Sale price')->numeric()->minValue(0)->lt('price')->prefix('$'),
                        Select::make('currency')->options(['EGP' => 'EGP', 'USD' => 'USD', 'EUR' => 'EUR'])->default('EGP')->required(),
                        TextInput::make('duration_minutes')->label('Duration (minutes)')->numeric()->minValue(15)->helperText('Used for sorting and filters.'),
                        TextInput::make('min_age')->label('Minimum age')->numeric()->minValue(0)->maxValue(99),
                    ]),
                    Bilingual::text('duration_label', 'Duration as shown', max: 40),
                    Bilingual::textarea('included', 'What is included', rows: 2),
                    Bilingual::textarea('requirements', 'Requirements', rows: 2),
                    Bilingual::textarea('availability', 'Availability', rows: 2, helper: 'For example: Daily at sunrise, weather permitting.'),
                ]),
                Tab::make('Images')->icon(Heroicon::OutlinedPhoto)->schema([
                    SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->maxSize(8192),
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->maxSize(8192)->maxFiles(12)->panelLayout('grid'),
                ]),
                Tab::make('SEO')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    Bilingual::text('meta_title', 'Meta title', max: 70),
                    Bilingual::textarea('meta_description', 'Meta description', rows: 2),
                ]),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Publishing')->schema([
                    Select::make('status')->options(PublishStatus::class)->default(PublishStatus::Draft)->required(),
                    DateTimePicker::make('published_at')->native(false),
                    Toggle::make('is_featured')->label('Feature on homepage'),
                ]),
                Section::make('Where and what')->schema([
                    Select::make('destination_id')->relationship('destination', 'slug')
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', 'en'))->preload()->required(),
                    Select::make('category_id')->relationship('category', 'slug', fn (Builder $query) => $query->forActivities())
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', 'en'))->preload()->required(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['destination', 'category', 'media']))
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square()->label(''),
                Columns::translated('title', 'Activity')->wrap(),
                TextColumn::make('destination.name')->label('Destination')->badge(),
                TextColumn::make('category.name')->label('Type'),
                TextColumn::make('price')->money(fn (Activity $record) => $record->currency)->sortable(),
                TextColumn::make('status')->badge(),
                ToggleColumn::make('is_featured')->label('Featured'),
            ])
            ->filters([
                SelectFilter::make('status')->options(PublishStatus::class),
                SelectFilter::make('destination')->relationship('destination', 'slug')->preload(),
                SelectFilter::make('category')->relationship('category', 'slug', fn (Builder $query) => $query->forActivities())->preload(),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('preview')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (Activity $record) => route('activities.show', ['activity' => $record]), shouldOpenInNewTab: true)
                    ->visible(fn (Activity $record) => $record->isPublished()),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make(), RestoreBulkAction::make()])]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
            'create' => CreateActivity::route('/create'),
            'edit' => EditActivity::route('/{record}/edit'),
        ];
    }
}

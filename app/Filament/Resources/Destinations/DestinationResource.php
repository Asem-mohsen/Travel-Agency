<?php

namespace App\Filament\Resources\Destinations;

use App\Filament\Resources\Destinations\Pages\CreateDestination;
use App\Filament\Resources\Destinations\Pages\EditDestination;
use App\Filament\Resources\Destinations\Pages\ListDestinations;
use App\Filament\Support\Bilingual;
use App\Filament\Support\Columns;
use App\Models\Destination;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DestinationResource extends Resource
{
    protected static ?string $model = Destination::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make()->tabs([
                Tab::make('Content')->schema([
                    Bilingual::text('name', 'Name', required: true, max: 80, fillsSlug: true),
                    Columns::slug('name'),
                    Bilingual::textarea('summary', 'Summary', rows: 2),
                    Bilingual::textarea('description', 'Description', rows: 5),
                ]),
                Tab::make('Images')->schema([
                    SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->maxSize(8192)->imageEditor()
                        ->helperText('Landscape photo, at least 1600 px wide. JPEG, PNG or WebP up to 8 MB.'),
                    SpatieMediaLibraryFileUpload::make('gallery')->collection('gallery')->image()->multiple()->reorderable()->maxSize(8192)->maxFiles(20),
                ]),
                Tab::make('SEO')->schema([
                    Bilingual::text('meta_title', 'Meta title', max: 70),
                    Bilingual::textarea('meta_description', 'Meta description', rows: 2, helper: 'About 155 characters. Leave empty to use the summary.'),
                ]),
            ]),
            Section::make('Visibility')->columns(2)->schema([
                Toggle::make('is_published')->label('Published')->default(true),
                Toggle::make('is_featured')->label('Show on homepage'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->collection('cover')->conversion('thumb')->square(),
                Columns::translated('name', 'Name'),
                TextColumn::make('trips_count')->counts('trips')->label('Trips'),
                TextColumn::make('activities_count')->counts('activities')->label('Activities'),
                ToggleColumn::make('is_featured')->label('Homepage'),
                ToggleColumn::make('is_published')->label('Published'),
            ])
            ->filters([TrashedFilter::make()])
            ->recordActions([EditAction::make(), DeleteAction::make(), RestoreAction::make()]);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDestinations::route('/'),
            'create' => CreateDestination::route('/create'),
            'edit' => EditDestination::route('/{record}/edit'),
        ];
    }
}

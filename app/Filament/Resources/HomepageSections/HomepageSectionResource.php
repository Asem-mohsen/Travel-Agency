<?php

namespace App\Filament\Resources\HomepageSections;

use App\Filament\Resources\HomepageSections\Pages\ManageHomepageSections;
use App\Filament\Support\Bilingual;
use App\Models\HomepageSection;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/** The fixed homepage sections: editors change their words, order and visibility, not their layout. */
class HomepageSectionResource extends Resource
{
    protected static ?string $model = HomepageSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Homepage';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Bilingual::text('eyebrow', 'Small label above the heading', max: 60),
            Bilingual::text('title', 'Heading', max: 120),
            Bilingual::textarea('subtitle', 'Text under the heading', rows: 2),
            Bilingual::text('cta_label', 'Button label', max: 40),
            TextInput::make('cta_url')->label('Button link')->maxLength(255)
                ->helperText('A path on this site, such as /trips. The Arabic site adds /ar by itself.')
                ->regex('/^\/[A-Za-z0-9\-\/_?=&#]*$/'),
            SpatieMediaLibraryFileUpload::make('image')->collection('image')->image()->imageEditor()->maxSize(8192)
                ->visible(fn (?HomepageSection $record) => in_array($record?->key, ['hero', 'plan_cta', 'final_cta'], true))
                ->helperText('Background photo. Landscape, at least 2000 px wide.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->columns([
                TextColumn::make('key')->label('Section')->formatStateUsing(fn (string $state) => str($state)->replace('_', ' ')->title()),
                TextColumn::make('title')->getStateUsing(fn (HomepageSection $r) => $r->getTranslation('title', 'en', false))->wrap(),
                ToggleColumn::make('is_enabled')->label('Shown'),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageHomepageSections::route('/')];
    }
}

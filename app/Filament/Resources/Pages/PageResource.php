<?php

namespace App\Filament\Resources\Pages;

use App\Enums\PublishStatus;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Support\Bilingual;
use App\Filament\Support\Columns;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocument;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    /** The About, Privacy and Terms pages are linked from the site; they are edited, not removed. */
    public const SYSTEM_SLUGS = ['about', 'privacy-policy', 'terms'];

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Bilingual::text('title', 'Title', required: true, max: 120, fillsSlug: true),
            Columns::slug()->disabled(fn (?Page $record) => in_array($record?->slug, self::SYSTEM_SLUGS, true))->dehydrated(),
            Bilingual::textarea('intro', 'Introduction', rows: 3),
            Bilingual::rich('body', 'Body'),
            SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->maxSize(8192),
            Section::make('SEO')->collapsed()->schema([
                Bilingual::text('meta_title', 'Meta title', max: 70),
                Bilingual::textarea('meta_description', 'Meta description', rows: 2),
            ]),
            Select::make('status')->options(PublishStatus::class)->default(PublishStatus::Published)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->getStateUsing(fn (Page $r) => $r->getTranslation('title', 'en', false)),
                TextColumn::make('slug')->prefix('/'),
                TextColumn::make('status')->badge(),
                TextColumn::make('updated_at')->since(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}

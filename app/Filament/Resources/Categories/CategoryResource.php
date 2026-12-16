<?php

namespace App\Filament\Resources\Categories;

use App\Enums\CategoryType;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Support\Bilingual;
use App\Filament\Support\Columns;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Select::make('type')->options(CategoryType::class)->required()->default(CategoryType::Trip),
            Bilingual::text('name', 'Name', required: true, max: 80, fillsSlug: true),
            Columns::slug('name')->unique(ignoreRecord: true, modifyRuleUsing: fn ($rule, $get) => $rule->where('type', $get('type'))),
            TextInput::make('icon')->helperText('Heroicon name, for example heroicon-o-sun.')->maxLength(64),
            Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Columns::translated('name', 'Name'),
                TextColumn::make('type')->badge(),
                TextColumn::make('trips_count')->counts('trips')->label('Trips'),
                TextColumn::make('activities_count')->counts('activities')->label('Activities'),
                ToggleColumn::make('is_active')->label('Active'),
            ])
            ->filters([SelectFilter::make('type')->options(CategoryType::class)])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageCategories::route('/')];
    }
}

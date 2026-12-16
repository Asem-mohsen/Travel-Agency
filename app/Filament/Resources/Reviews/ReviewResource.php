<?php

namespace App\Filament\Resources\Reviews;

use App\Enums\ReviewSource;
use App\Enums\ReviewStatus;
use App\Filament\Resources\Reviews\Pages\ManageReviews;
use App\Models\Review;
use App\Services\ReviewService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getNavigationBadge(): ?string
    {
        return Review::where('status', ReviewStatus::Pending)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('customer_name')->required()->maxLength(120),
            TextInput::make('country')->maxLength(80),
            Select::make('rating')->options([5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star'])->required()->default(5),
            DatePicker::make('travelled_on')->native(false)->maxDate(now()),
            Select::make('trip_id')->label('Trip')->relationship('trip', 'slug')
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('title', 'en'))->searchable()->preload(),
            Select::make('activity_id')->label('Activity')->relationship('activity', 'slug')
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('title', 'en'))->searchable()->preload(),
            TextInput::make('title')->maxLength(120)->columnSpanFull(),
            Textarea::make('body')->label('Review')->required()->rows(5)->maxLength(3000)->columnSpanFull(),
            Select::make('locale')->label('Written in')->options(['en' => 'English', 'ar' => 'Arabic'])->default('en')->required(),
            Select::make('status')->options(ReviewStatus::class)->default(ReviewStatus::Approved)->required(),
            Toggle::make('is_featured')->label('Show as testimonial on the homepage'),
            SpatieMediaLibraryFileUpload::make('photo')->collection('photo')->image()->avatar()->maxSize(4096),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['trip', 'activity']))
            ->columns([
                TextColumn::make('customer_name')->label('Reviewer')->searchable()->description(fn (Review $r) => $r->country),
                TextColumn::make('rating')->formatStateUsing(fn (int $state) => str_repeat('★', $state).str_repeat('☆', 5 - $state))->color('warning')->sortable(),
                TextColumn::make('body')->limit(80)->wrap()->searchable(),
                TextColumn::make('subject')->label('For')->getStateUsing(fn (Review $r) => $r->trip?->getTranslation('title', 'en') ?? $r->activity?->getTranslation('title', 'en'))->limit(30)->placeholder('General'),
                TextColumn::make('status')->badge(),
                ToggleColumn::make('is_featured')->label('Testimonial')
                    ->disabled(fn (Review $r) => $r->status !== ReviewStatus::Approved || ! auth()->user()->can('update', $r)),
                TextColumn::make('source')->badge()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(ReviewStatus::class)->default(ReviewStatus::Pending->value),
                SelectFilter::make('source')->options(ReviewSource::class),
                SelectFilter::make('rating')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('approve')->icon(Heroicon::OutlinedCheck)->color('success')
                    ->visible(fn (Review $r) => $r->status !== ReviewStatus::Approved && auth()->user()->can('update', $r))
                    ->action(fn (Review $r) => app(ReviewService::class)->approve($r)),
                Action::make('reject')->icon(Heroicon::OutlinedXMark)->color('danger')
                    ->visible(fn (Review $r) => $r->status !== ReviewStatus::Rejected && auth()->user()->can('update', $r))
                    ->action(fn (Review $r) => app(ReviewService::class)->reject($r)),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approve')->icon(Heroicon::OutlinedCheck)->visible(fn () => auth()->user()->can('create', Review::class))
                        ->action(fn (Collection $records) => $records->each(fn (Review $r) => app(ReviewService::class)->approve($r))),
                    BulkAction::make('reject')->icon(Heroicon::OutlinedXMark)->visible(fn () => auth()->user()->can('create', Review::class))
                        ->action(fn (Collection $records) => $records->each(fn (Review $r) => app(ReviewService::class)->reject($r))),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageReviews::route('/')];
    }
}

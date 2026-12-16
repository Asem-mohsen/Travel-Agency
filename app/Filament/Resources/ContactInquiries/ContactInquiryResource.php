<?php

namespace App\Filament\Resources\ContactInquiries;

use App\Enums\InquiryStatus;
use App\Filament\RelationManagers\HistoryRelationManager;
use App\Filament\RelationManagers\InternalNotesRelationManager;
use App\Filament\Resources\ContactInquiries\Pages\ListContactInquiries;
use App\Filament\Resources\ContactInquiries\Pages\ViewContactInquiry;
use App\Filament\Support\SalesActions;
use App\Models\ContactInquiry;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ContactInquiryResource extends Resource
{
    protected static ?string $model = ContactInquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Messages';

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class])->visibleTo(auth()->user());
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getEloquentQuery()->whereNull('deleted_at')->where('status', InquiryStatus::New)->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Message')->columnSpan(2)->schema([
                TextEntry::make('topic')->formatStateUsing(fn ($state) => __('site.contact.topics.'.$state))->placeholder('—'),
                TextEntry::make('message')->prose(),
            ]),
            Section::make('Customer')->columnSpan(1)->schema([
                TextEntry::make('status')->badge(),
                TextEntry::make('assignee.name')->label('Owner')->placeholder('Unassigned'),
                TextEntry::make('name'),
                TextEntry::make('email')->copyable(),
                TextEntry::make('phone')->copyable()->placeholder('—'),
                TextEntry::make('created_at')->label('Received')->dateTime('d M Y, H:i'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')->searchable()->weight('bold'),
                TextColumn::make('name')->searchable(['name', 'email'])->description(fn (ContactInquiry $r) => $r->email),
                TextColumn::make('message')->limit(60)->wrap()->searchable(),
                SalesActions::statusColumn(InquiryStatus::class),
                SalesActions::assigneeColumn(),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(InquiryStatus::class)->multiple(),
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
            'index' => ListContactInquiries::route('/'),
            'view' => ViewContactInquiry::route('/{record}'),
        ];
    }
}

<?php

namespace App\Filament\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Staff-only notes on a booking, trip request or inquiry. Never shown to customers. */
class InternalNotesRelationManager extends RelationManager
{
    protected static string $relationship = 'internalNotes';

    protected static ?string $title = 'Internal notes';

    public function isReadOnly(): bool
    {
        return false;
    }

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()->can('view', $ownerRecord);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('body')->label('Note')->required()->rows(4)->maxLength(5000)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('body')->wrap()->label('Note'),
                TextColumn::make('author.name')->label('By'),
                TextColumn::make('created_at')->since()->label('When')->tooltip(fn ($record) => $record->created_at->toDayDateTimeString()),
            ])
            ->headerActions([
                CreateAction::make()->label('Add note')
                    ->authorize(fn () => auth()->user()->can('update', $this->getOwnerRecord()))
                    ->mutateDataUsing(fn (array $data) => $data + ['user_id' => auth()->id()]),
            ])
            ->recordActions([
                DeleteAction::make()->visible(fn ($record) => $record->user_id === auth()->id()),
            ]);
    }
}

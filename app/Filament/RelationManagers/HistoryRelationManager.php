<?php

namespace App\Filament\RelationManagers;

use App\Models\User;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Activity;

/** Read-only log of status and assignee changes, from spatie/laravel-activitylog. */
class HistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'activitiesAsSubject';

    protected static ?string $title = 'History';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()->can('view', $ownerRecord);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25])
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('d M Y, H:i'),
                TextColumn::make('causer.name')->label('By')->placeholder('Website'),
                TextColumn::make('event')->badge(),
                TextColumn::make('attribute_changes')->label('Change')->wrap()
                    ->getStateUsing(fn (Activity $record) => self::describe($record)),
            ]);
    }

    private static function describe(Activity $record): string
    {
        $new = $record->attribute_changes?->get('attributes', []) ?? [];
        $old = $record->attribute_changes?->get('old', []) ?? [];

        return collect($new)->map(function ($value, $key) use ($old) {
            $from = $old[$key] ?? null;
            if ($key === 'assigned_to') {
                $value = $value ? User::find($value)?->name : 'nobody';
                $from = $from ? User::find($from)?->name : 'nobody';
            }

            return str($key)->replace('_', ' ')->ucfirst().': '.($from !== null ? "{$from} → " : '').$value;
        })->implode(' · ') ?: 'Created';
    }
}

<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Str;

/** Small building blocks shared by several resources. */
class Columns
{
    /** Slug field that fills itself from the English title until someone edits it. */
    public static function slug(string $source = 'title'): TextInput
    {
        return TextInput::make('slug')
            ->required()
            ->maxLength(120)
            ->alphaDash()
            ->unique(ignoreRecord: true)
            ->helperText('Used in the page address, shared by both languages.');
    }

    /** Use on the English title field: ->live(onBlur: true)->afterStateUpdated(Columns::fillSlug()). */
    public static function fillSlug(): \Closure
    {
        return function (Get $get, Set $set, ?string $state, ?string $operation) {
            if ($operation === 'create' && blank($get('slug'))) {
                $set('slug', Str::slug((string) $state));
            }
        };
    }

    public static function translated(string $name, string $label): TextColumn
    {
        return TextColumn::make($name)
            ->label($label)
            ->getStateUsing(fn ($record) => $record->getTranslation($name, 'en', false) ?: $record->getTranslation($name, 'ar', false))
            ->description(fn ($record) => $record->getTranslation($name, 'ar', false) ?: null)
            ->searchable(query: fn ($query, string $search) => $query->where(fn ($q) => $q
                ->whereRaw('LOWER(json_extract('.$name.', \'$."en"\')) LIKE ?', ['%'.mb_strtolower($search).'%'])
                ->orWhereRaw('json_extract('.$name.', \'$."ar"\') LIKE ?', ['%'.$search.'%'])));
    }
}

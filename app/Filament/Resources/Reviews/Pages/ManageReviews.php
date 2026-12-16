<?php

namespace App\Filament\Resources\Reviews\Pages;

use App\Enums\ReviewSource;
use App\Filament\Resources\Reviews\ReviewResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageReviews extends ManageRecords
{
    protected static string $resource = ReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add review')
                ->mutateDataUsing(fn (array $data) => $data + ['source' => ReviewSource::Manual]),
        ];
    }
}

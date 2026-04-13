<?php

namespace App\Filament\Resources\ActivityIndicators\Pages;

use App\Filament\Resources\ActivityIndicators\ActivityIndicatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListActivityIndicators extends ListRecords
{
    protected static string $resource = ActivityIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

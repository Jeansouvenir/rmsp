<?php

namespace App\Filament\Resources\SspIndicators\Pages;

use App\Filament\Resources\SspIndicators\SspIndicatorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSspIndicators extends ListRecords
{
    protected static string $resource = SspIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

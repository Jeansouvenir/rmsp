<?php

namespace App\Filament\Resources\MediaHouses\Pages;

use App\Filament\Resources\MediaHouses\MediaHouseResource;
use App\Filament\Resources\MediaHouses\Widgets\MeadiahouseOverview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaHouses extends ListRecords
{
    protected static string $resource = MediaHouseResource::class;
    protected function getHeaderWidgets(): array
    {
        return [
            MeadiahouseOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

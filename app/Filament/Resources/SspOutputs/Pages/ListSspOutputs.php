<?php

namespace App\Filament\Resources\SspOutputs\Pages;

use App\Filament\Resources\SspOutputs\SspOutputResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSspOutputs extends ListRecords
{
    protected static string $resource = SspOutputResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

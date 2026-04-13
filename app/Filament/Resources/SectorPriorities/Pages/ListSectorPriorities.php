<?php

namespace App\Filament\Resources\SectorPriorities\Pages;

use App\Filament\Resources\SectorPriorities\SectorPriorityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSectorPriorities extends ListRecords
{
    protected static string $resource = SectorPriorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

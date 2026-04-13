<?php

namespace App\Filament\Resources\ProjectEntries\Pages;

use App\Filament\Resources\ProjectEntries\ProjectEntryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjectEntries extends ListRecords
{
    protected static string $resource = ProjectEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

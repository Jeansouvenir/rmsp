<?php

namespace App\Filament\Resources\EventTags\Pages;

use App\Filament\Resources\EventTags\EventTagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventTags extends ListRecords
{
    protected static string $resource = EventTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

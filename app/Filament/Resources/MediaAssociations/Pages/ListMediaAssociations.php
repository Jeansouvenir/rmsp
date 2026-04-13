<?php

namespace App\Filament\Resources\MediaAssociations\Pages;

use App\Filament\Resources\MediaAssociations\MediaAssociationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaAssociations extends ListRecords
{
    protected static string $resource = MediaAssociationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

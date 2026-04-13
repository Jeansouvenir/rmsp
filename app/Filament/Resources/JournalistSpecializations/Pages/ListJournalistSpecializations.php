<?php

namespace App\Filament\Resources\JournalistSpecializations\Pages;

use App\Filament\Resources\JournalistSpecializations\JournalistSpecializationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJournalistSpecializations extends ListRecords
{
    protected static string $resource = JournalistSpecializationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

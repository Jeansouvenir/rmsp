<?php

namespace App\Filament\Resources\SspInterventions\Pages;

use App\Filament\Resources\SspInterventions\SspInterventionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSspInterventions extends ListRecords
{
    protected static string $resource = SspInterventionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

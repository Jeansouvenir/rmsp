<?php

namespace App\Filament\Resources\Sspoutcomes\Pages;

use App\Filament\Resources\Sspoutcomes\SspoutcomeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSspoutcomes extends ListRecords
{
    protected static string $resource = SspoutcomeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\DevelopmentPartners\Pages;

use App\Filament\Resources\DevelopmentPartners\DevelopmentPartnersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDevelopmentPartners extends ListRecords
{
    protected static string $resource = DevelopmentPartnersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

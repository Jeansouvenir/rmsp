<?php

namespace App\Filament\Resources\OrganizationProfileCategories\Pages;

use App\Filament\Resources\OrganizationProfileCategories\OrganizationProfileCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationProfileCategories extends ListRecords
{
    protected static string $resource = OrganizationProfileCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

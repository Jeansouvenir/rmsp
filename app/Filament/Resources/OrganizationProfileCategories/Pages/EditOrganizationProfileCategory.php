<?php

namespace App\Filament\Resources\OrganizationProfileCategories\Pages;

use App\Filament\Resources\OrganizationProfileCategories\OrganizationProfileCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganizationProfileCategory extends EditRecord
{
    protected static string $resource = OrganizationProfileCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

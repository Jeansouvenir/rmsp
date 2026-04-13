<?php

namespace App\Filament\Resources\MediaAssociations\Pages;

use App\Filament\Resources\MediaAssociations\MediaAssociationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaAssociation extends EditRecord
{
    protected static string $resource = MediaAssociationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

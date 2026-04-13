<?php

namespace App\Filament\Resources\MediaHouses\Pages;

use App\Filament\Resources\MediaHouses\MediaHouseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaHouse extends EditRecord
{
    protected static string $resource = MediaHouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

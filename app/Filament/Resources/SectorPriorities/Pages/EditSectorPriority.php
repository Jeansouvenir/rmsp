<?php

namespace App\Filament\Resources\SectorPriorities\Pages;

use App\Filament\Resources\SectorPriorities\SectorPriorityResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSectorPriority extends EditRecord
{
    protected static string $resource = SectorPriorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

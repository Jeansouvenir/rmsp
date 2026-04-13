<?php

namespace App\Filament\Resources\ProjectEntries\Pages;

use App\Filament\Resources\ProjectEntries\ProjectEntryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectEntry extends EditRecord
{
    protected static string $resource = ProjectEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

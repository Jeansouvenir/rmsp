<?php

namespace App\Filament\Resources\SspOutputs\Pages;

use App\Filament\Resources\SspOutputs\SspOutputResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSspOutput extends EditRecord
{
    protected static string $resource = SspOutputResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\Sspoutcomes\Pages;

use App\Filament\Resources\Sspoutcomes\SspoutcomeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSspoutcome extends EditRecord
{
    protected static string $resource = SspoutcomeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

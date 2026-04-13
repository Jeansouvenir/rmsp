<?php

namespace App\Filament\Resources\SspInterventions\Pages;

use App\Filament\Resources\SspInterventions\SspInterventionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSspIntervention extends EditRecord
{
    protected static string $resource = SspInterventionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

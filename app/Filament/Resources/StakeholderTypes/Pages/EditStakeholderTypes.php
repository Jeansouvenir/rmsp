<?php

namespace App\Filament\Resources\StakeholderTypes\Pages;

use App\Filament\Resources\StakeholderTypes\StakeholderTypesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditStakeholderTypes extends EditRecord
{
    protected static string $resource = StakeholderTypesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

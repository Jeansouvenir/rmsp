<?php

namespace App\Filament\Resources\StakeholderPlans\Pages;

use App\Filament\Resources\StakeholderPlans\StakeholderPlansResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditStakeholderPlans extends EditRecord
{
    protected static string $resource = StakeholderPlansResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

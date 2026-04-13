<?php

namespace App\Filament\Resources\StakeholderThemes\Pages;

use App\Filament\Resources\StakeholderThemes\StakeholderThemesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditStakeholderThemes extends EditRecord
{
    protected static string $resource = StakeholderThemesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

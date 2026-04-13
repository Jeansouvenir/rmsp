<?php

namespace App\Filament\Resources\PlannedActivities\Pages;

use App\Filament\Resources\PlannedActivities\PlannedActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPlannedActivity extends EditRecord
{
    protected static string $resource = PlannedActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

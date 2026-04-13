<?php

namespace App\Filament\Resources\PlannedActivities\Pages;

use App\Filament\Resources\PlannedActivities\PlannedActivityResource;
use App\Filament\Resources\PlannedActivities\Widgets\PlannedActivitiesOverview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPlannedActivities extends ListRecords
{
    protected static string $resource = PlannedActivityResource::class;
    protected function getHeaderWidgets(): array
    {
        return [
            PlannedActivitiesOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

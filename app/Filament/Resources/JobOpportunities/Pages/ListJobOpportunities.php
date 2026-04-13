<?php

namespace App\Filament\Resources\JobOpportunities\Pages;

use App\Filament\Resources\JobOpportunities\JobOpportunityResource;
use App\Filament\Resources\JobOpportunities\Widgets\JobOpportunitiesOverview;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ListRecords;

class ListJobOpportunities extends ListRecords
{
    protected static string $resource = JobOpportunityResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            JobOpportunitiesOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

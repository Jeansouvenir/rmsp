<?php

namespace App\Filament\Resources\StakeholderPlans\Pages;

use App\Filament\Resources\StakeholderPlans\StakeholderPlansResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStakeholderPlans extends ListRecords
{
    protected static string $resource = StakeholderPlansResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

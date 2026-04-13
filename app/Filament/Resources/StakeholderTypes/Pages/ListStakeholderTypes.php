<?php

namespace App\Filament\Resources\StakeholderTypes\Pages;

use App\Filament\Resources\StakeholderTypes\StakeholderTypesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStakeholderTypes extends ListRecords
{
    protected static string $resource = StakeholderTypesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

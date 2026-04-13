<?php

namespace App\Filament\Resources\StakeholderThemes\Pages;

use App\Filament\Resources\StakeholderThemes\StakeholderThemesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStakeholderThemes extends ListRecords
{
    protected static string $resource = StakeholderThemesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

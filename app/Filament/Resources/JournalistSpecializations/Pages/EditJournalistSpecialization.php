<?php

namespace App\Filament\Resources\JournalistSpecializations\Pages;

use App\Filament\Resources\JournalistSpecializations\JournalistSpecializationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditJournalistSpecialization extends EditRecord
{
    protected static string $resource = JournalistSpecializationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

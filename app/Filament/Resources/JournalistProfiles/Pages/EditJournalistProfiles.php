<?php

namespace App\Filament\Resources\JournalistProfiles\Pages;

use App\Filament\Resources\JournalistProfiles\JournalistProfilesResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditJournalistProfiles extends EditRecord
{
    protected static string $resource = JournalistProfilesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

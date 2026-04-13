<?php

namespace App\Filament\Resources\DevelopmentPartners\Pages;

use App\Filament\Resources\DevelopmentPartners\DevelopmentPartnersResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDevelopmentPartners extends EditRecord
{
    protected static string $resource = DevelopmentPartnersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

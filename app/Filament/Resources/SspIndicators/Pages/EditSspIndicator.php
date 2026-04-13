<?php

namespace App\Filament\Resources\SspIndicators\Pages;

use App\Filament\Resources\SspIndicators\SspIndicatorResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditSspIndicator extends EditRecord
{
    protected static string $resource = SspIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

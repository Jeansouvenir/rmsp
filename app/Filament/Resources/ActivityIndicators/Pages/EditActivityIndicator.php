<?php

namespace App\Filament\Resources\ActivityIndicators\Pages;

use App\Filament\Resources\ActivityIndicators\ActivityIndicatorResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditActivityIndicator extends EditRecord
{
    protected static string $resource = ActivityIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

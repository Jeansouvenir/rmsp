<?php

namespace App\Filament\Resources\DocumentRecords\Pages;

use App\Filament\Resources\DocumentRecords\DocumentRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentRecord extends EditRecord
{
    protected static string $resource = DocumentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

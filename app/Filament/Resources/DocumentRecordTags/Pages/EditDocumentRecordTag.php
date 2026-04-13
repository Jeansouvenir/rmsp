<?php

namespace App\Filament\Resources\DocumentRecordTags\Pages;

use App\Filament\Resources\DocumentRecordTags\DocumentRecordTagResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentRecordTag extends EditRecord
{
    protected static string $resource = DocumentRecordTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

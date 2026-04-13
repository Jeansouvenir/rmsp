<?php

namespace App\Filament\Resources\DocumentRecordCategories\Pages;

use App\Filament\Resources\DocumentRecordCategories\DocumentRecordCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentRecordCategory extends EditRecord
{
    protected static string $resource = DocumentRecordCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}

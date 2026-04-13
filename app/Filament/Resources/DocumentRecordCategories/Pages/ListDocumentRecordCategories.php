<?php

namespace App\Filament\Resources\DocumentRecordCategories\Pages;

use App\Filament\Resources\DocumentRecordCategories\DocumentRecordCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentRecordCategories extends ListRecords
{
    protected static string $resource = DocumentRecordCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

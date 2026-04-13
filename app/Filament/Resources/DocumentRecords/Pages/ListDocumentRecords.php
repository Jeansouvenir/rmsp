<?php

namespace App\Filament\Resources\DocumentRecords\Pages;

use App\Filament\Resources\DocumentRecords\DocumentRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentRecords extends ListRecords
{
    protected static string $resource = DocumentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

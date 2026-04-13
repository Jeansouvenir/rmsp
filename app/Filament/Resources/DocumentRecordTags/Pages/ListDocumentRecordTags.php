<?php

namespace App\Filament\Resources\DocumentRecordTags\Pages;

use App\Filament\Resources\DocumentRecordTags\DocumentRecordTagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentRecordTags extends ListRecords
{
    protected static string $resource = DocumentRecordTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

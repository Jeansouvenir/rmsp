<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewDocument extends ViewRecord
{
    protected static string $resource = DocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Add the Print Action
            Action::make('print_pdf')
                ->label(__('Print Document'))
                ->icon('heroicon-m-printer')
                ->color('info')
                ->url(fn (\App\Models\Document $record): string => route('PRINT.DOCUMENT', ['id' => $record->id]))
                ->openUrlInNewTab(),

            \Filament\Actions\EditAction::make(),
        ];
    }
}

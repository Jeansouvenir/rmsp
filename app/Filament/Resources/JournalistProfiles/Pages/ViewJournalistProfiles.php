<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\Documents\DocumentResource;
use App\Filament\Resources\JournalistProfiles\JournalistProfilesResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewJournalistProfiles extends ViewRecord
{
    protected static string $resource = JournalistProfilesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Add the Print Action
            Action::make('print_pdf')
                ->label(__('Print Document'))
                ->icon('heroicon-m-printer')
                ->color('info')
                ->url(fn (\App\Models\JournalistProfiles $record): string => route('PRINT.JOURNALIST', ['id' => $record->id]))
                ->openUrlInNewTab(),

            \Filament\Actions\EditAction::make(),
        ];
    }
}



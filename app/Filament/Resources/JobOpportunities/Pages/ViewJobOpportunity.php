<?php

    namespace App\Filament\Resources\JobOpportunityResource\Pages;

use App\Filament\Resources\JobOpportunities\JobOpportunityResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewJobOpportunity extends ViewRecord
{
    protected static string $resource = JobOpportunityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Add the Print Action
            Action::make('print_job')
                ->label(__('Print this Job'))
                ->icon('heroicon-m-printer')
                ->color('info')
                ->url(fn ($record): string => route('PRINT.JOB', ['id' => $record->id]))
                ->openUrlInNewTab(),

            \Filament\Actions\EditAction::make(),
        ];
    }
}
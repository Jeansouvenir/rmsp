<?php

namespace App\Filament\Resources\JournalistProfiles\Pages;

use App\Filament\Resources\JournalistProfiles\JournalistProfilesResource;
use App\Filament\Resources\JournalistProfiles\Widgets\JournalistsOverview;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJournalistProfiles extends ListRecords
{
    protected static string $resource = JournalistProfilesResource::class;
    protected function getHeaderWidgets(): array
    {
        return [
            JournalistsOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            // ExportAction::make()
            //     ->label('Export Achievements')
            //     ->exporter(AchievementExporter::class)
            //     ->icon('heroicon-o-arrow-down-tray'),

            // ImportAction::make()
            //     ->label('Import Achievements')
            //     ->importer(AchievementImporter::class)
            //     ->icon('heroicon-o-arrow-up-tray')
            //     ->color('success'),

            Action::make('print')
                ->label(__('Print Journalists'))
                ->color('info')
                ->icon('heroicon-o-printer')
                ->url(fn ($record): string => route('PRINT.ALL.JOURNALISTS'))
                ->openUrlInNewTab(),
                
            CreateAction::make(),
        ];
    }
}

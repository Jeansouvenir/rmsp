<?php

namespace App\Filament\Resources\Achievements\Pages;

use App\Filament\Exports\AchievementExporter;
use App\Filament\Imports\AchievementImporter;
use App\Filament\Resources\Achievements\AchievementResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListAchievements extends ListRecords
{
    protected static string $resource = AchievementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Export Achievements')
                ->exporter(AchievementExporter::class)
                ->icon('heroicon-o-arrow-down-tray'),

            ImportAction::make()
                ->label('Import Achievements')
                ->importer(AchievementImporter::class)
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success'),

            Action::make('print')
                ->label(__('Print Records'))
                ->color('info')
                ->icon('heroicon-o-printer')
                ->url(fn ($record): string => route('PRINT.ALL.ACHIEVEMENT'))
                ->openUrlInNewTab(),
            
            CreateAction::make(),
        ];
    }
}

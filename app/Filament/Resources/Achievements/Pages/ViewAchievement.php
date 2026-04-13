<?php

namespace App\Filament\Resources\Achievements\Pages;
use App\Filament\Resources\Achievements\AchievementResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewAchievement extends ViewRecord
{
    protected static string $resource = AchievementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Add the Print Action
            Action::make('print_pdf')
                ->label(__('Print Achievement'))
                ->icon('heroicon-m-printer')
                ->color('info')
                ->url(fn ($record): string => route('PRINT.ACHIEVEMENT', ['id' => $record->id]))
                ->openUrlInNewTab(),

            \Filament\Actions\EditAction::make(),
        ];
    }
}
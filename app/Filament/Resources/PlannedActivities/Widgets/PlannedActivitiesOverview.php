<?php

namespace App\Filament\Resources\PlannedActivities\Widgets;

use App\Models\PlannedActivity;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PlannedActivitiesOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Planned Activities', 'Planned Activities')
                ->label('Total Planned Activities')
                ->value(PlannedActivity::count())
                ->color('primary')
                ->description('Total planned activities'),

            Stat::make('Total Budget', 'RWF ' . number_format((float) PlannedActivity::sum('budget'), 0, '.', ','))
                ->label(__('Total Budget Amount'))
                ->icon('heroicon-o-banknotes')
                ->color('success')
                ->description('Total budget for all planned activities'),

            Stat::make('Active Planned Activities', 'Planned Activities')
                ->label(__('Active Planned Activities'))
                ->value(PlannedActivity::where('start_date', '<=', now())->where('end_date', '>=', now())->count())
                ->icon('heroicon-o-clock')
                ->color('success')
                ->description('Total budget for all planned activities'),

            // Stat::make('Finished Planned Activities', 'Planned Activities')
            //     ->label(__('Finished Planned Activities'))
            //     ->value(PlannedActivity::where('end_date', '<', now())->count())
            //     ->icon('heroicon-o-check-circle')
            //     ->color('success')
            //     ->description('Total budget for all planned activities'),
            ];
    }
}

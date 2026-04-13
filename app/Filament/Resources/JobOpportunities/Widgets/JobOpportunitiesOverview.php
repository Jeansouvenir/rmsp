<?php

namespace App\Filament\Resources\JobOpportunities\Widgets;

use App\Models\JobOpportunity;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class JobOpportunitiesOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Job Opportunities', 'Job Opportunities')
                ->label('Total Jobs')
                ->value(JobOpportunity::count()),

            Stat::make('Active Jobs', 'Jobs')
                ->label('Active Jobs')
                ->value(JobOpportunity::where('status', 'active')->count()),
            
            Stat::make('Inactive Jobs', 'Jobs')
                ->label('Inactive Jobs')
                ->value(JobOpportunity::where('status', 'inactive')->count()),
        ];
    }
}

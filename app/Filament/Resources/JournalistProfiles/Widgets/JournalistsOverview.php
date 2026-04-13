<?php

namespace App\Filament\Resources\JournalistProfiles\Widgets;

use App\Models\JournalistProfiles;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class JournalistsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Journalists', 'Journalists')
                ->label('Total Journalists')
                ->value(JournalistProfiles::count()),

            Stat::make('Active Journalists', 'Journalists')
                ->label('Active Journalists')
                ->value(JournalistProfiles::where('public_visibility_status', 'active')->count()),
            
            Stat::make('Inactive Journalists', 'Journalists')
                ->label('Inactive Journalists')
                ->value(JournalistProfiles::where('public_visibility_status', 'inactive')->count()),

            Stat::make('Male Journalists', 'Journalists')
                ->label('Male Journalists')
                ->value(JournalistProfiles::where('gender', 'Male')->count()),

            Stat::make('Male Journalists', 'Journalists')
                ->label('Female Journalists')
                ->value(JournalistProfiles::where('gender', 'Female')->count()),

            Stat::make('Other Journalists', 'Journalists')
                ->label('Other(Gender) Journalists')
                ->value(JournalistProfiles::where('gender', 'other')->count()),
        ];
    }
}

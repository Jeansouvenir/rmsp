<?php

namespace App\Livewire;

use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->icon('heroicon-m-user-group')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before),
            
            Stat::make('Active Users', User::where('is_active', true)->count())
                ->color('success')
                ->descriptionIcon('heroicon-m-arrow-trending-up'),
                
            Stat::make('Inactive Users', User::where('is_active', false)->count())
                ->color('danger'),
        ];
    }
}

<?php

namespace App\Filament\Resources\MediaHouses\Widgets;

use App\Models\MediaHouse;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MeadiahouseOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Media Houses', 'Mediahouses')
                ->label('Total Media Houses')
                ->value(MediaHouse::count()),

            Stat::make('Featured Media Houses', 'Mediahouses')
                ->label('Featured Media Houses')
                ->value(MediaHouse::where('is_featured', '1')
                ->count()),

            Stat::make('Unfeatured Media Houses', 'Mediahouses')
                ->label('Unfeatured Media Houses')
                ->value(MediaHouse::where('is_featured', '0')
                ->count()),
        ];
    }
}

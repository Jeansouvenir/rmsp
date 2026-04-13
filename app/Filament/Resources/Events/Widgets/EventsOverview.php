<?php

namespace App\Filament\Resources\Events\Widgets;

use App\Filament\Resources\Events\EventResource;
use App\Models\Event;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('total_events', Event::count())
                ->label(__('Total Events'))
                ->color('primary')
                ->description('Total registered events'),

             Stat::make('upcoming_events', EventResource::getEloquentQuery()->where('end_date', '>', now())->count())
                ->label(__('Upcoming Events'))
                ->color('info')
                ->description('Total Upcoming events'),

             Stat::make('past_events', EventResource::getEloquentQuery()->where('end_date', '<', now())->count())
                ->label(__('Past Events'))
                ->color('danger')
                ->description('Total Past events'),

             Stat::make('active_events', Event::where('visibility_status', 'active')->count())
                ->label(__('Active Events'))
                ->color('success')
                ->description('Total Active events'),

             Stat::make('inactive_events', Event::where('visibility_status', 'inactive')->count())
                ->label(__('Inactive Events'))
                ->color('danger')
                ->description('Total Inactive events'),
        ];
    }
}

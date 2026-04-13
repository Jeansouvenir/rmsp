<?php

namespace App\Filament\Widgets;

use App\Models\JournalistProfiles;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class JournalistsChart extends ChartWidget
{
    public static function canView(): bool
    {
        // Check if the user is logged in and has the required roles
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin', 'arj_admin']);
    }
    protected ?string $heading = 'Journalists Chart';

    protected function getData(): array
    {
            // 1. Fetch dynamic counts from the database using Eloquent and grouping
        $data = JournalistProfiles::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->get();

        // 2. Format the numbers for the chart (fallback to 0 if none exist)
        $maleCount = $data->where('gender', 'male')->first()?->total ?? 0;
        $femaleCount = $data->where('gender', 'female')->first()?->total ?? 0;
        $otherCount = $data->whereNotIn('gender', ['male', 'female'])->first()?->total ?? 0;

        // 3. Optional: Only show categories that have data
        $datasets = [];
        $labels = [];
        $colors = [];

        if ($maleCount > 0) {
            $datasets[] = $maleCount;
            $labels[] = 'Male';
            $colors[] = '#36A2EB'; // Blue
        }

        if ($femaleCount > 0) {
            $datasets[] = $femaleCount;
            $labels[] = 'Female';
            $colors[] = '#FF6384'; // Pink
        }

        if ($otherCount > 0) {
            $datasets[] = $otherCount;
            $labels[] = 'Other/Unspecified';
            $colors[] = '#FFCE56'; // Yellow
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Journalists',
                    'data' => $datasets, // Dynamic numbers
                    'backgroundColor' => $colors, // Distinct colors
                    'hoverOffset' => 10, // Animation effect on hover
                ],
            ],
            'labels' => $labels, // Dynamic labels
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        // Adjust display options (legends, positioning)
        return [
            'plugins' => [
                'maintainAspectRatio' => true,
                'aspectRatio' => 2,
                'layout' => [
                        'padding' => [
                        'left' => 50,  // Add massive horizontal padding 
                        'right' => 50, // to force the chart to be smaller in the center
                        'bottom' => 20,
                        ],
                    ],
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                    // This adds space between the legend items and the chart
                    'padding' => 25, 
                    'usePointStyle' => true, // Optional: Makes legend markers circles
                    ],
                ],
            ],
            'cutout' => '65%', // Adjusts the "hole" size (donut thickness)
        ];
    }
}

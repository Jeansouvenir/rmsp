<?php

namespace App\Livewire;

use App\Models\JournalistProfiles;
use App\Models\MediaHouse;
use App\Models\MediaType;
use App\Models\JournalistSpecialization;
use Livewire\Component;

class DataStatistics extends Component
{
    public array $census = [];
    public array $grandTotals = [];
    public array $ownershipStats = [];
    public array $genderStats = [];

    public function mount()
    {
        // 1. Media House Logic (Existing)
        $mediaTypes = MediaType::all();
        $mediaHouses = MediaHouse::whereNotNull('media_category')->get();
        $totalHouses = $mediaHouses->count();

        $this->census = $mediaTypes->map(function ($type) use ($mediaHouses) {
            $housesInType = $mediaHouses->filter(fn($h) => in_array((string)$type->id, (array)$h->media_category));
            return [
                'label' => $type->name,
                'total' => $housesInType->count(),
                'public' => $housesInType->where('ownership_type', 'public')->count(),
                'private' => $housesInType->where('ownership_type', 'private')->count(),
                'community' => $housesInType->where('ownership_type', 'community')->count(),
                'faith-based' => $housesInType->where('ownership_type', 'faith-based')->count(),
                'non-profit' => $housesInType->where('ownership_type', 'non-profit')->count(),
            ];
        })->toArray();

        // 2. Grand Totals (Existing)
        $this->grandTotals = [
            'total' => array_sum(array_column($this->census, 'total')),
            'public' => array_sum(array_column($this->census, 'public')),
            'private' => array_sum(array_column($this->census, 'private')),
            'community' => array_sum(array_column($this->census, 'community')),
            'faith-based' => array_sum(array_column($this->census, 'faith-based')),
            'non-profit' => array_sum(array_column($this->census, 'non-profit')),
        ];

        // 3. Ownership Percentage Cards
        $ownershipTypes = [
            'public' => 'Public',
            'private' => 'Private',
            'community' => 'Community',
            'faith-based' => 'Religious',
            'non-profit' => 'Non-Profit',
        ];

        foreach ($ownershipTypes as $key => $label) {
            $count = $mediaHouses->where('ownership_type', $key)->count();
            $this->ownershipStats[] = [
                'label' => $label,
                'outlets' => $count,
                'perc' => $totalHouses > 0 ? number_format(($count / $totalHouses) * 100, 1) : 0
            ];
        }

        // 4. Gender Stats by Specialization (The Fix)
        $allSpecializations = JournalistSpecialization::all();
        $allJournalists = JournalistProfiles::all();

        $this->genderStats = $allSpecializations->map(function ($spec) use ($allJournalists) {
            // Filter journalists where 'specialization' column matches the spec ID
            $group = $allJournalists->where('specialization', $spec->id);
            $total = $group->count();
            
            $femaleCount = $group->where('gender', 'female')->count();
            $maleCount = $group->where('gender', 'male')->count();

            return [
                'role' => $spec->name,
                'w' => $total > 0 ? round(($femaleCount / $total) * 100) : 0,
                'm' => $total > 0 ? round(($maleCount / $total) * 100) : 0,
                'total_count' => $total
            ];
        })->where('total_count', '>', 0) // Only show roles that actually have data
          ->values()
          ->toArray();
    }

    public function render()
    {
        return view('livewire.data-statistics');
    }
}
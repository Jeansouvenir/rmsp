<?php

namespace App\Livewire;

use App\Models\MediaHouse;
use App\Models\MediaType;
use Livewire\Component;
use Livewire\WithPagination;

class FeaturedMedia extends Component
{
    use WithPagination;

    public $search = ''; // Track the search input
    public $typeMap;
    public $totalFeatured;

    // Reset pagination to page 1 whenever the search term changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. Start the base query
        $query = MediaHouse::query()->where('is_featured', true);

        // 2. Apply search filter if user has typed something
        $query->when($this->search, function ($q) {
            $q->where(function($subQuery) {
                $subQuery->where('name', 'like', '%' . $this->search . '%')
                         // Optional: Search by district too
                         ->orWhereHas('district', function($d) {
                             $d->where('name', 'like', '%' . $this->search . '%');
                         });
            });
        });

        // 3. Get total count based on the current search
        $this->totalFeatured = $query->count();

        // 4. Get paginated results
        $featuredMedia = $query->with('district')->paginate(12);

        // 5. Fetch type map
        $this->typeMap = MediaType::pluck('name', 'id')->toArray();

        return view('livewire.featured-media', [
            'featuredMedia' => $featuredMedia,
        ]);
    }
}
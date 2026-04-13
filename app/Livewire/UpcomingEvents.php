<?php

namespace App\Livewire;

use App\Models\MediaHouse;
use App\Models\MediaType;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Event;

class UpcomingEvents extends Component
{
    use WithPagination;

    public $search = ''; // Track the search input
    public $typeMap;
    public $totalEvent;

    // Reset pagination to page 1 whenever the search term changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. Start the query builder (DO NOT use paginate here)
        $query = \App\Models\Event::query()
            ->with(['stakeholder', 'district']) 
            ->where('end_date', '>=', now())
            ->where('visibility_status', 'active')
            ->orderBy('end_date', 'asc');

        // 2. Apply search filter to the BUILDER
        $query->when($this->search, function ($q) {
            $q->where(function($subQuery) {
                $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhereHas('district', function($d) {
                            $d->where('name', 'like', '%' . $this->search . '%');
                        });
            });
        });

        // 3. Get total count from the builder
        $this->totalEvent = $query->count();

        // 4. Finally, execute the pagination
        $upcomingEvent = $query->paginate(12);

        return view('livewire.upcoming-events', [
            'upcomingEvent' => $upcomingEvent,
        ]);
    }
}
<?php

namespace App\Livewire;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithPagination;

class MediaEvents extends Component
{
    use WithPagination;

    public $search = '';

    // Reset both paginators when the search term changes
    public function updatingSearch()
    {
        $this->resetPage('upcomingPage');
        $this->resetPage('pastPage');
    }

    public $totalUpcomingEvents;
    public $totalPastEvents;

    public function render()
    {
        // Shared base query for both sections
        $baseQuery = Event::query()
            ->with(['stakeholder', 'district'])
            ->where('visibility_status', 'active')
            ->when($this->search, function ($q) {
                $q->where(function($subQuery) {
                    $subQuery->where('name', 'like', '%' . $this->search . '%')
                        ->orWhereHas('district', function($d) {
                            $d->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            });

        // 1. Upcoming Events: Uses 'upcomingPage' for the URL parameter
        $upcomingEvents = (clone $baseQuery)
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'asc')
            ->paginate(9, ['*'], 'upcomingPage');

        // 2. Past Events: Uses 'pastPage' for the URL parameter
        $pastEvents = (clone $baseQuery)
            ->where('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->paginate(9, ['*'], 'pastPage');

        $this->totalUpcomingEvents = $upcomingEvents->total();
        $this->totalPastEvents = $pastEvents->total();

        return view('livewire.media-events', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents'     => $pastEvents,
        ]);
    }
}
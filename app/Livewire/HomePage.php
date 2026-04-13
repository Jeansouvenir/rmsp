<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\JobOpportunity;
use App\Models\JournalistProfiles;
use App\Models\MediaAssociation;
use App\Models\MediaHouse;
use App\Models\Post;
use App\Models\MediaType;
use Livewire\Component;

class HomePage extends Component
{
    public $mediaHouses;
    public $journalists;
    public $mediaAssociations;
    public $events;
    public $jobs;
    public $posts;
    public $featuredMedia;
    public $upcomingEvents;

    public function mount() {
        $this->mediaHouses = MediaHouse::count() ?? 0;

        $this->journalists = JournalistProfiles::count() ?? 0;

        $this->mediaAssociations = MediaAssociation::count() ?? 0;

        $this->events = Event::count() ?? 0;

        $this->jobs = JobOpportunity::where('status', 'active')
            ->where('end_date', '>=', now())
            ->count() ?? 0;
            
        $this->posts = Post::count() ?? 0;

            
        // $this->featuredMedia = MediaHouse::where('is_featured', true)
        //     ->take(4)
        //     ->get();

        $this->upcomingEvents = Event::where('end_date', '>=', now())
            ->where('visibility_status', 'active')
            ->orderBy('end_date', 'asc')
            ->take(3)
            ->get();
    }
    public function render()
    {
       // Assign to class properties using $this->
    $this->featuredMedia = MediaHouse::with('district')
        ->where('is_featured', true)
        ->take(4) // Limiting to 4 as per your previous requirement
        ->get();
        
    $this->typeMap = MediaType::pluck('name', 'id')->toArray();

    return view('livewire.home-page', [
        'featuredMedia' => $this->featuredMedia,
        'typeMap' => $this->typeMap
    ]);
    }
}

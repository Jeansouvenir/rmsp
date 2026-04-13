<?php

namespace App\Livewire;

use App\Models\MediaHouse;
use App\Models\MediaType;
use Livewire\Component;

class OverView extends Component
{
    public $radioCount;
    public $tvCount;
    public $printCount;
    public $onlineCount;
    public $communityCount;

     public function mount()
    {
        // count radio outlets
        $radioId = MediaType::where('name', 'Radio')->value('id');
        $this->radioCount = MediaHouse::whereJsonContains('media_category', (string)$radioId)
        ->count();

        // count television outlets
        $tvId = MediaType::where('name', 'Television')->value('id');
        $this->tvCount = MediaHouse::whereJsonContains('media_category', (string)$tvId)
        ->count();
        // count print outlets
        $printId = MediaType::where('name', 'Print Media')->value('id');
        $this->printCount = MediaHouse::whereJsonContains('media_category', (string)$printId)
        ->count();
        // count online outlets
        $onlineId = MediaType::where('name', 'Online Media')->value('id');
        $this->onlineCount = MediaHouse::whereJsonContains('media_category', (string)$onlineId)
        ->count();
        // count community outlets
        $communityId = MediaType::where('name', 'Community Media')->value('id');
        $this->communityCount = MediaHouse::whereJsonContains('media_category', (string)$communityId)
        ->count();
    }
    public function render()
    {
        return view('livewire.over-view');
    }
}

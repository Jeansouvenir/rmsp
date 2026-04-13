<?php

namespace App\Livewire;

use App\Models\MediaAssociation;
use App\Models\MediaHouse;
use App\Models\MediaType;
use Livewire\Component;


class MediaDirectory extends Component
{
    public $radioCount;
    public $tvCount;
    public $printCount;
    public $onlineCount;
    public $mediaAssociations;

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

        // get all media associations
        $this->mediaAssociations = MediaAssociation::with('stakeholder')
            ->orderBy('name', 'asc')
            ->limit(4)
            ->get();
    }

    public function render()
    {
        return view('livewire.media-directory');
    }
}

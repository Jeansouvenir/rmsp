<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Event as EventModel;

class SingleEvent extends Component
{
    // 2. Use the alias for the type-hint
    public EventModel $event; 

    // 3. Use the alias in the mount method
    public function mount(EventModel $event)
    {
        $this->event = $event->load([
            'district',      
            'stakeholder',
        ]);
    }

    public function render()
    {
        return view('livewire.single-event');
    }
}

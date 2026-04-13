<?php

namespace App\Livewire;

use App\Models\JobOpportunity;
use Livewire\Component;

class SingleJobOpportunity extends Component
{
    public JobOpportunity $opportunity;

    public function mount(JobOpportunity $opportunity)
    {
        $this->opportunity = $opportunity->load(['stakeholder', 'jobCategory']);
    }

    public function render()
    {
        return view('livewire.single-job-opportunity');
    }
}
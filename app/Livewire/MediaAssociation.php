<?php

namespace App\Livewire;

use Livewire\Component;

use Livewire\WithPagination;

class MediaAssociation extends Component 
{
    use WithPagination;

    // 1. Define the search property
    public $search = '';

    // 2. Reset pagination when searching to avoid "no results" on page 2+
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $associations = \App\Models\MediaAssociation::query()
            ->with(['stakeholder']) // Still eager load this for your list display
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name', 'asc')
            ->paginate(6);

        return view('livewire.media-association', [
            'associations' => $associations,
            'totalAsociations' => $associations->total()
        ]);
    }
}

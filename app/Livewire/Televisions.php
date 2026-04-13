<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MediaHouse;
use App\Models\MediaType;

class Televisions extends Component
{
    use WithPagination;

    public $search = '';
    public $totalTelevisions = 0;

    // IMPORTANT: Remove 'public $televisions' from here if it exists.
    // Public properties cannot store Paginator objects.

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $type = MediaType::where('name', 'Television')->first();

        if ($type) {
            $query = MediaHouse::query()
                ->whereJsonContains('media_category', (string) $type->id)
                ->where(function ($mainQuery) {
                    $searchTerm = '%' . strtolower($this->search) . '%';
                    
                    $mainQuery->whereRaw('LOWER(name) LIKE ?', [$searchTerm])
                        ->orWhereHas('stakeholder', function ($q) use ($searchTerm) {
                            $q->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                        });
                });

            $this->totalTelevisions = $query->count();

            // Fetch the paginated results as a LOCAL variable
            $televisions = $query->with(['stakeholder', 'district'])
                ->paginate(5); 
        } else {
            // If no type is found, return an empty paginator so ->links() doesn't crash
            $televisions = MediaHouse::where('id', 0)->paginate(9);
            $this->totalTelevisions = 0;
        }

        return view('livewire.televisions', [
            'televisions' => $televisions 
        ]);
    }
}
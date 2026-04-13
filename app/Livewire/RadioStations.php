<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MediaHouse;
use App\Models\MediaType;

class RadioStations extends Component
{
    use WithPagination;

    public $search = '';
    public $totalRadios = 0;

    // IMPORTANT: Remove 'public $televisions' from here if it exists.
    // Public properties cannot store Paginator objects.

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $type = MediaType::where('name', 'Radio')->first();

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

            $this->totalRadios = $query->count();

            // Fetch the paginated results as a LOCAL variable
            $radios = $query->with(['stakeholder', 'district'])
                ->paginate(4); 
        } else {
            // If no type is found, return an empty paginator so ->links() doesn't crash
            $radio = MediaHouse::where('id', 0)->paginate(9);
            $this->totalRadios = 0;
        }

        return view('livewire.radio-stations', [
            'radios' => $radios
        ]);
    }
}

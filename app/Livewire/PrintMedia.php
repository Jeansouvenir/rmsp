<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MediaHouse;
use App\Models\MediaType;

class PrintMedia extends Component
{
    use WithPagination;

    public $search = '';
    public $totalPrintMedias = 0;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $type = MediaType::where('name', 'Print Media')->first();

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

            $this->totalPrintMedias = $query->count();

            // Fetch the paginated results as a LOCAL variable
            $printMedias = $query->with(['stakeholder', 'district'])
                ->paginate(5); 
        } else {
            // If no type is found, return an empty paginator so ->links() doesn't crash
            $printMedias = MediaHouse::where('id', 0)->paginate(9);
            $this->totalPrintMedias = 0;
        }

        return view('livewire.print-media', [
            'printMedias' => $printMedias 
        ]);
    }
}
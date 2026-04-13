<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\MediaHouse;
use App\Models\MediaType;

class OnlineMedia extends Component
{
    use WithPagination;

    public $search = '';
    public $totalOnlineMedias = 0;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $type = MediaType::where('name', 'Online Media')->first();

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

            $this->totalOnlineMedias = $query->count();

            // Fetch the paginated results as a LOCAL variable
            $onlineMedias = $query->with(['stakeholder', 'district'])
                ->paginate(5); 
        } else {
            // If no type is found, return an empty paginator so ->links() doesn't crash
            $onlineMedias = MediaHouse::where('id', 0)->paginate(9);
            $this->totalOnlineMedias = 0;
        }

        return view('livewire.online-media', [
            'onlineMedias' => $onlineMedias 
        ]);
    }
}
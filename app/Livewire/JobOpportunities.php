<?php

namespace App\Livewire;

use App\Models\JobOpportunity;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

class JobOpportunities extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage('jobs-page');
        $this->resetPage('interns-page');
    }

    /**
     * Helper to apply the improved search logic
     */
    protected function applySearch(Builder $query)
    {
        return $query->when($this->search, function ($query) {
            $query->where(function ($q) {
                $term = '%' . $this->search . '%';
                
                // Search in local columns
                $q->where('title', 'like', $term)
                  ->orWhere('job_location', 'like', $term) // assuming job_location based on your Blade file
                  ->orWhere('description', 'like', $term);

                // If "job_position" is a column in your table, add it here:
                if (\Schema::hasColumn('job_opportunities', 'job_position')) {
                    $q->orWhere('job_position', 'like', $term);
                }

                // Search in related Stakeholder name
                $q->orWhereHas('stakeholder', function ($sq) use ($term) {
                    $sq->where('name', 'like', $term);
                });
            });
        });
    }

    public function render()
    {
        // 1. Base Query for Jobs (Not Internships)
        $jobsQuery = JobOpportunity::query()
            ->with(['stakeholder', 'jobCategory'])
            ->whereHas('jobCategory', function ($query) {
                $query->where('title', '!=', 'Internship');
            })
            ->whereDate('end_date', '>=', now())
            ->oldest('end_date');

        // 2. Base Query for Internships
        $internshipsQuery = JobOpportunity::query()
            ->with(['stakeholder', 'jobCategory'])
            ->whereHas('jobCategory', function ($query) {
                $query->where('title', 'Internship');
            })
            ->whereDate('end_date', '>=', now())
            ->oldest('end_date');

        return view('livewire.job-opportunities', [
            'jobs' => $this->applySearch($jobsQuery)->paginate(8, pageName: 'jobs-page'),
            'internships' => $this->applySearch($internshipsQuery)->paginate(8, pageName: 'interns-page'),
        ]);
    }
}
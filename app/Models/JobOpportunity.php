<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOpportunity extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'title', 'job_position', 'slug', 'description', 'attachment', 
        'stakeholder_id', 'job_category_id', 'job_location',
        'posted_on', 'end_date', 'status'
    ];

    protected $casts = [
        'attachment' => 'array',
        'end_date' => 'date',
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
    public function jobCategory() {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    // added
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

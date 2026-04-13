<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgressReport extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name','planned_activity_id', 'reporting_period',
        'achieved_value','evidence_document', 'submitted_date',
        'progress_description'
    ];

    protected $casts = [
        'evidence_document' => 'array'
    ];

    public function planned_activity() {
        return $this->belongsTo(PlannedActivity::class, 'planned_activity_id');
    }
}

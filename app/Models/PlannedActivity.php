<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlannedActivity extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'stakeholder_plan_id', 'title', 'description', 'start_date',
        'end_date', 'location', 'expected_output', 'responsible_unit',
        'budget'
    ];

    public function stakeholder_plan() {
        return $this->belongsTo(StakeholderPlans::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class StakeholderPlans extends Model
{
    use SoftDeletes, Prunable;
    protected $fillable = [
        'stakeholder_id', 'title', 'description', 
        'strategic_objectives', 'date', 'planned_budget'
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
}

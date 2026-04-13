<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class ActivityIndicator extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name','planned_activity_id', 'indicator_id', 'baseline',
        'current_value', 'target_value', 'reporting_frequency',
    ];

    public function planned_activity() {
        return $this->belongsTo(PlannedActivity::class, 'planned_activity_id');
    }
    public function indicator() {
        return $this->belongsTo(Indicator::class);
    }
}

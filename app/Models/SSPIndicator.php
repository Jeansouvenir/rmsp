<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class SSPIndicator extends Model
{
    use SoftDeletes, Prunable;

    protected $table = 'ssp_indicators';

    protected $fillable = [
        'ssp_intervention_id', 'name',
        'unit_of_measure', 'baseline', 'target',
        'reporting_frequency'
    ];

    public function sspIntervention() {
        return $this->belongsTo(SSPIntervention::class, 'ssp_intervention_id');
    }
}

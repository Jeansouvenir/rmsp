<?php

namespace App\Models;

use App\Models\SSPOutput;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class SSPIntervention extends Model
{
    use SoftDeletes, Prunable;

    protected $table = 'ssp_interventions';

    protected $fillable = [
        'ssp_output_id', 'institution_id',
        'title', 'description'
    ];

    public function ssp_output() {
        return $this->belongsTo(SSPOutput::class);
    }

    public function institution() {
        return $this->belongsTo(Institution::class);
    }
}

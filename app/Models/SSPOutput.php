<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class SSPOutput extends Model
{
    use SoftDeletes, Prunable;

    protected $table = 'ssp_outputs';

    protected $fillable = [
        'ssp_outcome_id', 'title', 'description'
    ];

    public function outcome() {
        return $this->belongsTo(sspoutcome::class, 'ssp_outcome_id');
    }
}

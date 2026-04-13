<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Indicator extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'indicator_type', 'unit_of_measure', 'sector_priority_id',
        'description', 'submitted_date', 'status'
    ];

    public function sectorPriority() {
        return $this->belongsTo(SectorPriority::class, 'sector_priority_id');
    }
}

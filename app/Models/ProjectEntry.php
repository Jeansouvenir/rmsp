<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectEntry extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'title', 'implementer', 'partners', 'start_date', 'end_date',
        'status', 'geographic_coverage', 'themes', 'objectives',
        'outputs', 'links_to_evidence'
    ];

    protected $casts = [
        'links_to_evidence' => 'array'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class SectorPriority extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'governance', 'sub_sector', 
        'description', 'reference_document'
    ];

    protected $casts = [
        'reference_document' => 'array'
    ];
}

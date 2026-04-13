<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class sspoutcome extends Model
{
    use SoftDeletes, Prunable;

    protected $table = 'ssp_outcomes';

    protected $fillable = [
        'title', 'description', 'reference_document'
    ];

    protected $casts = [
        'reference_document' => 'array'
    ];
}

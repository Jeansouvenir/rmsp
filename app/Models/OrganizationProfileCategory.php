<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationProfileCategory extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name'
    ];

    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institution extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'stakeholder_id', 'institution_role', 
        'legal_mandate', 'jurisdiction', 'services_provided'
    ];

    protected $casts = [];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
}

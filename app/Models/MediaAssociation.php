<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaAssociation extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'stakeholder_id', 'membership_type', 'target_group',
        'area_of_work', 'number_of_members', 'services_offered'
    ];

    protected $casts = [
        'services_offered' => 'array'
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
}

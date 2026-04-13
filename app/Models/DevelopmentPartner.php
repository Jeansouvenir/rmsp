<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class DevelopmentPartner extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'stakeholder_id', 'partner_type',
        'thematic_focus', 'support_type',
        'operational_period', 'geographic_scope'
    ];

    protected $casts = [
        'geographic_scope' => 'array'
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
}

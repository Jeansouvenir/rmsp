<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'stakeholder_id', 'full_name', 'position_title',
        'email', 'phone', 'preferred_contact', 'status'
    ];

    public function stakeholder() {
        return$this->belongsTo(Stakeholder::class);
    }
}

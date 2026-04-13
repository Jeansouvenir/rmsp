<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class StakeholderThemes extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = ['name', 'stakeholder_id', 'theme_id'];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }
    public function theme() {
        return $this->belongsTo(Themes::class);
    }
}

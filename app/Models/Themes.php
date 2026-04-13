<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Themes extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = ['name', 'description', 'attachment'];

    protected $casts = [
        'attachment' => 'array'
    ];

    public function stakeholderTheme() {
        return $this->belongsTo(StakeholderThemes::class);
    }
}

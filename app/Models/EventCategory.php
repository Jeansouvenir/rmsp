<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventCategory extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = ['name'];

    public function events()
    {
        return $this->belongsToMany(Event::class, 'event_event_category');
    }
}

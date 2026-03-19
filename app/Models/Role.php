<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'slug'];

    // public function user()
    // {
    //     return $this->hasMany(User::class);
    // }

    public function prunable()
    {
        return static::where('created_at', '<=', now()->subMonths(3));
    }
}

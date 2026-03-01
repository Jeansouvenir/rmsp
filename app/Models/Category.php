<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, Prunable;
    protected $fillable = ['name', 'slug'];

    public function prunable()
    {
        return static::where('created_at', '<=', now()->subMonths(3));
    }
}

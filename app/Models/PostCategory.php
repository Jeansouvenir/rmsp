<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostCategory extends Model
{
    //
    use SoftDeletes, Prunable;

    protected $fillable = ['name'];

    public function posts() 
    {
        return $this->hasMany(Post::class);
    }
}

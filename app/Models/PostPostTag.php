<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostPostTag extends Model
{
    use Prunable, SoftDeletes;

    protected $fillable = ['post_id', 'post_tag_id'];

    
}

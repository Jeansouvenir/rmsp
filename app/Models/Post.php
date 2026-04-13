<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'slug', 'image', 'content', 
        'user_id', 'post_category_id', 'post_tag_id',
        'published_at', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function postCategory() 
    {
        return $this->belongsTo(PostCategory::class);
    }

    public function postTags()
    {
        // Define the relationship and explicitly name the pivot table
        return $this->belongsToMany(PostTag::class, 'post_post_tags');
    }

    protected static function booted()
    {
        
        // Delete file when the record is deleted
        static::forceDeleted(function ($post) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
        });

        // Optional: Manual cleanup on update if not using deleteReplacedFiles()
        static::updating(function ($post) {
            if ($post->isDirty('image')) {
                Storage::disk('public')->delete($post->getOriginal('image'));
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    //
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'description', 'venue', 'district_id', 'published_at', 'banner',
        'slug', 'start_date', 'end_date', 'stakeholder_id', 'event_category_id',
        'event_tag_id', 'contact_person', 'contact_person_phone', 'contact_person_email',
        'registration_link', 'visibility_status', 'event_report', 'event_report_files'
    ];

    protected $casts = [
        'event_report_files' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // added
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tags()
    {
        return $this->belongsToMany(EventTag::class, 'event_event_tag');
    }

    public function categories()
    {
        return $this->belongsToMany(EventCategory::class, 'event_event_category');
    }

    public function district() {
        return $this->belongsTo(District::class);
    }

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }

    protected static function booted()
    {
        
        // Delete file when the record is deleted
        static::forceDeleted(function ($event) {
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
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

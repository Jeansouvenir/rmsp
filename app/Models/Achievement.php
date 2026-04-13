<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Achievement extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'title', 'description', 'year',
        'stakeholder_id', 'evidence_document', 'photo_url'
    ];

    protected $casts = [
        'evidence_document' => 'array',
        'photo_url' => 'array'
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }

    protected static function booted()
    {
        // When a record is updating, find files that were removed from the array and delete them
        static::updating(function ($model) {
            if ($model->isDirty('evidence_document')) {
                $oldFiles = $model->getOriginal('evidence_document') ?? [];
                $newFiles = $model->evidence_document ?? [];

                // Find files that exist in old list but not in new list
                $deletedFiles = array_diff($oldFiles, $newFiles);

                foreach ($deletedFiles as $file) {
                    Storage::disk('private')->delete($file);
                }
            }
        });
    }
}

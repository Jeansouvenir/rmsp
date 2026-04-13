<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaHouse extends Model
{
    use SoftDeletes, Prunable;

    public $fillable = [
            'name', 'stakeholder_id', 'media_category', 'ownership_type',
            'broadcast_scope', 'is_featured', 'primary_language', 'secondary_language',
            'editorial_focus', 'licence_status', 'licence_issuer',
            'licence_expiry_date', 'audience_size_estimate', 'newsroom_size',
            'year_started_operations',
        ];

    public $casts = [
        'media_category' => 'array',
        'is_featured' => 'boolean',
        'secondary_language' => 'array',
    ];

    public function journalists()
    {
        return $this->belongsToMany(JournalistProfiles::class, 'journalist_media_house');
    }

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'location');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(MediaType::class, 'media_category');
    }
}

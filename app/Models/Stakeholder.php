<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stakeholder extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'name', 'short_name', 'logo', 'date_established',
        'registration_status', 'registration_number', 'description',
        'mission', 'vision', 'physical_address', 'district_id', 'sector_id',
        'website','email', 'phone', 'social_media_links'
    ];

    protected $casts = [
        'social_media_links' => 'array',
    ];

    public function district() {
        return $this->belongsTo(District::class);
    }
    public function sector() {
        return $this->belongsTo(Sector::class);
    }

    public function mediaAssociation()
    {
        return $this->hasOne(\App\Models\MediaAssociation::class, 'stakeholder_id');
    }

    protected static function booted()
    {
        static::creating(function ($stakeholder) {
            // Change stakeholder_id to registration_number
            if (empty($stakeholder->registration_number)) {
                $lastStakeholder = static::query()
                    ->where('registration_number', 'LIKE', 'SHO-%')
                    ->latest('id')
                    ->first();

                $nextNumber = 1;

                if ($lastStakeholder && $lastStakeholder->registration_number) {
                    // Matching the SHO- prefix
                    if (preg_match('/^SHO-(\d+)$/', $lastStakeholder->registration_number, $matches)) {
                        $nextNumber = ((int)$matches[1]) + 1;
                    }
                }

                // Save to the correct column
                $stakeholder->registration_number = 'SHO-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}

<?php

namespace App\Models;

use App\Models\MediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationProfile extends Model
{

    use SoftDeletes, Prunable;
    protected $fillable = [
        'unique_id',
        'name',
        'email',
        'phone',
        'organization_profile_category_id',
        'media_type_id',
        'ownership_type',
        'established_date',
        'coverage_area',
        'district_id',
        'sector_id',
        'website',
        'social_media',
        'description',
        'services',
        'status'
    ];

    protected $casts = [
        'social_media' => 'array',
        'services' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(OrganizationProfileCategory::class, 'organization_profile_category_id');
    }

    public function mediaType()
    {
        return $this->belongsTo(MediaType::class, 'media_type_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id');
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id');
    }

    protected static function booted()
    {
        static::creating(function ($organizationProfile) {
            // Change stakeholder_id to registration_number
            if (empty($organizationProfile->unique_id)) {
                $lastOrganizationProfile = static::query()
                    ->where('unique_id', 'LIKE', 'OP-%')
                    ->latest('id')
                    ->first();

                $nextNumber = 1;

                if ($lastOrganizationProfile && $lastOrganizationProfile->unique_id) {
                    // Matching the OP- prefix
                    if (preg_match('/^OP-(\d+)$/', $lastOrganizationProfile->unique_id, $matches)) {
                        $nextNumber = ((int)$matches[1]) + 1;
                    }
                }

                // Save to the correct column
                $organizationProfile->unique_id = 'OP-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}

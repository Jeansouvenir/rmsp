<?php

namespace App\Models;

use App\Models\MediaHouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalistProfiles extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'full_name', 'gender', 'date_of_birth', 'email', 'phone',
        'media_house_id', 'accreditation_status', 'press_card_number',
        'specialization', 'district_id', 'sector_id', 'disability_inclusion_info',
        'bio', 'photo', 'public_visibility_status',
    ];

    public function mediaHouses()
    {
        return $this->belongsToMany(MediaHouse::class, 
        'journalist_media_house',
        'journalist_profile_id'
        );
    }

    public function specialization()
    {
        return $this->belongsTo(JournalistSpecialization::class, 'specialization', 'id');
    }
    
    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}

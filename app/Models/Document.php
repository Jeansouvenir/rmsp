<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'title', 'document_type', 'summary', 'file_path',
        'publication_date', 'authoring_organisation', 'stakeholder_id',
        'theme_id', 'keywords', 'languages', 'access_level',
        'date_uploaded', 'user_id'
    ];

    protected $casts = [
        'languages' => 'array',
        'keywords' => 'array',
        'publication_date' => 'datetime',
    ];

    public function stakeholder() {
        return $this->belongsTo(Stakeholder::class);
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function theme() {
        return $this->belongsTo(Themes::class);
    }
}

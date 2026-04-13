<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentRecord extends Model
{
    use SoftDeletes, Prunable;

    protected $fillable = [
        'title',
        'document_record_category_id',
        'document_record_tag_id',
        'author',
        'published_date',
        'summary',
        'file',
    ];

    protected $casts = [
        'file' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(DocumentRecordCategory::class, 'document_record_category_id');
    }

    public function tag()
    {
        return $this->belongsTo(DocumentRecordTag::class, 'document_record_tag_id');
    }

}

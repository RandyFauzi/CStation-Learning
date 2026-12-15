<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningResource extends Model
{
    protected $fillable = [
        'lesson_id',
        'title',
        'file_type',
        'storage_disk',
        'storage_key',
        'file_size_bytes',
        'download_count',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}

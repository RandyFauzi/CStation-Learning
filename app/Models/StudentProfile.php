<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = ['user_id', 'education_level', 'institution', 'learning_goals'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

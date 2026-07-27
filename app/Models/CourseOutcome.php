<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseOutcome extends Model
{
    protected $fillable = ['course_id', 'position', 'description'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}

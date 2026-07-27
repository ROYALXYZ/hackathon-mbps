<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proposal extends Model
{
    protected $fillable = ['internship_id', 'document_path', 'document_name', 'cv_path', 'duration_months', 'pic_email', 'pic_phone', 'student_phone', 'reason', 'description', 'skills', 'conversion_rows', 'purpose', 'addressed_to', 'supporting_documents', 'message', 'status', 'review_note', 'submitted_at'];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'conversion_rows' => 'array'];
    }

    public function internship(): BelongsTo
    {
        return $this->belongsTo(Internship::class);
    }
}

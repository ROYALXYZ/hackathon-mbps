<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Internship extends Model
{
    protected $fillable = ['id_magang', 'nim', 'student_name', 'student_email', 'study_program', 'internship_type', 'company_name', 'company_address', 'pic_name', 'pic_title', 'start_date', 'end_date', 'period_months', 'semester', 'academic_year', 'fik_status', 'fik_flow_status', 'fik_document_path', 'cover_letter_url', 'dpl_name', 'dpl_email', 'fik_synced_at', 'activated_at', 'password'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'fik_synced_at' => 'datetime', 'activated_at' => 'datetime', 'password' => 'hashed'];
    }

    public function workflowEvents(): HasMany
    {
        return $this->hasMany(WorkflowEvent::class);
    }

    public function proposal(): HasOne
    {
        return $this->hasOne(Proposal::class);
    }

    public function conversionProposal(): HasOne
    {
        return $this->hasOne(ConversionProposal::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConversionProposalItem extends Model
{
    protected $fillable = ['course_id', 'outcome_ids', 'activity', 'objective', 'hours'];

    protected function casts(): array { return ['outcome_ids' => 'array']; }

    public function proposal(): BelongsTo { return $this->belongsTo(ConversionProposal::class, 'conversion_proposal_id'); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
}

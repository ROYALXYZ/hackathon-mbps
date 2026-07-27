<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConversionProposal extends Model
{
    protected $fillable = ['internship_id', 'status', 'review_note'];

    public function internship(): BelongsTo { return $this->belongsTo(Internship::class); }
    public function items(): HasMany { return $this->hasMany(ConversionProposalItem::class); }
}

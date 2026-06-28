<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'followup_date', 'notes', 'status'])]
class LeadFollowup extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'followup_date' => 'date',
        ];
    }

    /**
     * Get the lead details.
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}

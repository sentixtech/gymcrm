<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['branch_id', 'name', 'email', 'phone', 'source', 'status', 'assigned_to', 'notes'])]
class Lead extends Model
{
    use HasFactory;

    /**
     * Get the branch the lead is registered at.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the staff user assigned to the lead.
     */
    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the follow-up history for this lead.
     */
    public function followups(): HasMany
    {
        return $this->hasMany(LeadFollowup::class);
    }
}

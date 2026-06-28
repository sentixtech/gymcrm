<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['member_id', 'membership_id', 'trainer_id', 'start_date', 'end_date', 'freeze_start', 'freeze_end', 'status'])]
class Subscription extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'freeze_start' => 'date',
            'freeze_end' => 'date',
        ];
    }

    /**
     * Get the member who owns this subscription.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the membership plan details.
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    /**
     * Get the trainer assigned to this subscription (for personal training).
     */
    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    /**
     * Get the freeze logs for this subscription.
     */
    public function freezes(): HasMany
    {
        return $this->hasMany(SubscriptionFreeze::class);
    }

    /**
     * Get cancellations if any.
     */
    public function cancellations(): HasMany
    {
        return $this->hasMany(Cancellation::class);
    }
}

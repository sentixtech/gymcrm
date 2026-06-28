<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['subscription_id', 'reason', 'refund_amount', 'penalty_fee', 'status'])]
class Cancellation extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'refund_amount' => 'decimal:2',
            'penalty_fee' => 'decimal:2',
        ];
    }

    /**
     * Get the subscription that was cancelled.
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}

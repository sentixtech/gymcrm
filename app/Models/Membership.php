<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'duration_type', 'duration_count', 'price', 'gst_percent', 'benefits', 'freeze_rules', 'cancellation_rules', 'status'])]
class Membership extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'freeze_rules' => 'array',
            'cancellation_rules' => 'array',
            'price' => 'decimal:2',
            'gst_percent' => 'decimal:2',
        ];
    }

    /**
     * Get subscriptions for this membership.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}

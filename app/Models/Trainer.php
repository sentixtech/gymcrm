<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'salary', 'commission_percent', 'specialization', 'working_hours', 'rating'])]
class Trainer extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'working_hours' => 'array',
            'salary' => 'decimal:2',
            'commission_percent' => 'decimal:2',
            'rating' => 'decimal:2',
        ];
    }

    /**
     * Get the user user record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get subscriptions assigned to this trainer (e.g. personal training).
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get workout plans assigned by this trainer.
     */
    public function workoutPlans(): HasMany
    {
        return $this->hasMany(WorkoutPlan::class);
    }

    /**
     * Get diet plans assigned by this trainer.
     */
    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }
}

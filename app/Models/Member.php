<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id', 'branch_id', 'member_code', 'photo', 'id_proof', 'dob', 'gender',
    'blood_group', 'emergency_contact', 'height', 'weight', 'bmi', 'medical_details',
    'goals', 'status'
])]
class Member extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'emergency_contact' => 'array',
            'dob' => 'date',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
            'bmi' => 'decimal:2',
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
     * Get the branch the member is registered in.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get subscriptions of the member.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get current active subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->where('status', 'active');
    }

    /**
     * Get workout plans assigned to the member.
     */
    public function workoutPlans(): HasMany
    {
        return $this->hasMany(WorkoutPlan::class);
    }

    /**
     * Get diet plans assigned to the member.
     */
    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }

    /**
     * Get water intake logs.
     */
    public function waterIntakes(): HasMany
    {
        return $this->hasMany(WaterIntake::class);
    }

    /**
     * Get weight progress logs.
     */
    public function weightLogs(): HasMany
    {
        return $this->hasMany(WeightLog::class);
    }

    /**
     * Get invoices generated for this member.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}

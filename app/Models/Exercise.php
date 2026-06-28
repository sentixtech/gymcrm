<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['workout_category_id', 'name', 'description', 'video_url', 'difficulty'])]
class Exercise extends Model
{
    use HasFactory;

    /**
     * Get the category of the exercise.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WorkoutCategory::class, 'workout_category_id');
    }
}

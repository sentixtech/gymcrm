<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class WorkoutCategory extends Model
{
    use HasFactory;

    /**
     * Get exercises in this category.
     */
    public function exercises(): HasMany
    {
        return $this->hasMany(Exercise::class);
    }
}

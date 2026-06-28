<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug'])]
class DietCategory extends Model
{
    use HasFactory;

    /**
     * Get meal/diet plans under this category.
     */
    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }
}

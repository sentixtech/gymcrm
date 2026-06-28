<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['code', 'discount_type', 'value', 'min_purchase', 'max_discount', 'expires_at', 'usage_limit', 'used_count', 'status'])]
class Coupon extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
        ];
    }
}

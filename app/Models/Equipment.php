<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['branch_id', 'name', 'serial_number', 'purchase_date', 'warranty_expiry', 'vendor_details', 'status'])]
class Equipment extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiry' => 'date',
            'vendor_details' => 'array',
        ];
    }

    /**
     * Get the branch the equipment belongs to.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the maintenance logs for this equipment.
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(EquipmentMaintenance::class);
    }
}

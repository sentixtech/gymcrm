<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['key', 'value'])]
class CmsSetting extends Model
{
    use HasFactory;

    /**
     * Get or set key-value setting dynamically.
     */
    public static function getVal(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        // Try decoding as JSON, if it fails, return as string
        $decoded = json_decode($setting->value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $setting->value;
    }

    public static function setVal(string $key, $value)
    {
        $valStr = is_array($value) || is_object($value) ? json_encode($value) : $value;
        return self::updateOrCreate(['key' => $key], ['value' => $valStr]);
    }
}

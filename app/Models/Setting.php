<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

    public static function banners($settings): array
    {
        return $settings['banners'] ?? array_values(array_filter([
            $settings['banner_1'] ?? null, $settings['banner_2'] ?? null, $settings['banner_3'] ?? null,
        ]));
    }

    public static function keyed()
    {
        return static::query()->get()->pluck('value', 'key');
    }

    public static function getValue($key, $default = null)
    {
        $row = static::where('key', $key)->first();

        return $row ? $row->value : $default;
    }

    public static function upsertKey($key, $value)
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}

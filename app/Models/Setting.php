<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    protected $casts = ['value' => 'array'];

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

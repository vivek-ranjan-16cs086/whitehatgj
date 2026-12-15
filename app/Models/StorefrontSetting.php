<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorefrontSetting extends Model
{
    protected $fillable = ['setting_key', 'setting_value'];

    public static function get(string $key, ?string $default = null): ?string
    {
        return cache()->remember('storefront-setting:'.$key, 300, fn () => static::where('setting_key', $key)->value('setting_value')) ?? $default;
    }
}

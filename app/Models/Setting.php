<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_name',
        'email',
        'facebook',
        'instagram',
        'maps',
        'address',
        'logo',
        'phone',
        'rajaongkir_api',
        'midtrans_secret_key',
        'midtrans_client_key',
        'midtrans_is_production',
    ];

    protected $casts = [
        'midtrans_is_production' => 'boolean',
    ];

    /**
     * Get the first setting record or create a new one
     */
    public static function first()
    {
        return static::query()->first() ?? static::create([
            'website_name' => 'Oleh-Oleh Sampit',
        ]);
    }

    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = static::first();
        return $setting->$key ?? $default;
    }

    /**
     * Set setting value by key
     */
    public static function set($key, $value)
    {
        $setting = static::first();
        $setting->update([$key => $value]);
        return $setting;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city_id',
        'province_id',
        'pos_code',
        'detail',
        'label',
        'recipient_name',
        'recipient_phone',
        'is_default',
        'type'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        // Ensure only one default address per user
        static::saving(function ($address) {
            if ($address->is_default) {
                static::where('user_id', $address->user_id)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }
        });
    }

    /**
     * Get the user that owns the address
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the city for this address
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the province for this address
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * Get full address string
     */
    public function getFullAddressAttribute()
    {
        return $this->detail . ', ' . $this->city->name . ', ' . $this->province->name . ' ' . $this->pos_code;
    }

    /**
     * Scope to get default address
     */
    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    /**
     * Scope to get admin addresses
     */
    public function scopeAdmin($query)
    {
        return $query->where('type', 'admin');
    }

    /**
     * Scope to get user addresses
     */
    public function scopeUser($query)
    {
        return $query->where('type', 'user');
    }
}

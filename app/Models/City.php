<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'province_id',
        'type',
        'postal_code',
    ];

    /**
     * Get the province that owns the city
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * Get addresses in this city
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get order origins in this city
     */
    public function orderOrigins()
    {
        return $this->hasMany(OrderOrigin::class);
    }

    /**
     * Get order destinations in this city
     */
    public function orderDestinations()
    {
        return $this->hasMany(OrderDestination::class);
    }

    /**
     * Get full location name (City, Province)
     */
    public function getFullNameAttribute()
    {
        return $this->name . ', ' . $this->province->name;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderOrigin extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'city_id',
        'province_id',
        'name',
        'address',
        'phone',
        'postal_code',
    ];

    /**
     * Get the order that owns the origin
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the city for this origin
     */
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    /**
     * Get the province for this origin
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
        return $this->address . ', ' . $this->city->name . ', ' . $this->province->name . ' ' . $this->postal_code;
    }
}

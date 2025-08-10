<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get cities in this province
     */
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /**
     * Get addresses in this province
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get order origins in this province
     */
    public function orderOrigins()
    {
        return $this->hasMany(OrderOrigin::class);
    }

    /**
     * Get order destinations in this province
     */
    public function orderDestinations()
    {
        return $this->hasMany(OrderDestination::class);
    }
}

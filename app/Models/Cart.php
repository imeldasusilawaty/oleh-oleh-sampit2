<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get the user that owns the cart item
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product for this cart item
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }



    /**
     * Get the total price for this cart item
     */
    public function getTotalPriceAttribute()
    {
        return $this->price * $this->quantity;
    }

    /**
     * Get the current price (product price)
     */
    public function getCurrentPriceAttribute()
    {
        return $this->product->final_price;
    }

    /**
     * Get display name for the cart item
     */
    public function getDisplayNameAttribute()
    {
        return $this->product->name;
    }

    /**
     * Check if the cart item is still available
     */
    public function getIsAvailableAttribute()
    {
        return $this->product->is_active && $this->product->stock >= $this->quantity;
    }
}

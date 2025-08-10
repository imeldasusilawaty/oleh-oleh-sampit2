<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'product_sku',
        'variant_info',
        'quantity',
        'unit_price',
        'total_price',
        'weight',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    /**
     * Get the order that owns the order detail
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product for this order detail
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get total weight for this order detail
     */
    public function getTotalWeightAttribute()
    {
        return $this->weight * $this->quantity;
    }
}

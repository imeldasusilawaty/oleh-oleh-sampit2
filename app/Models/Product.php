<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'discount_price',
        'stock',
        'height',
        'width',
        'length',
        'weight',
        'is_discount',
        'is_active',
        'is_featured',
        'sku',
        'meta_data',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'height' => 'decimal:2',
        'width' => 'decimal:2',
        'length' => 'decimal:2',
        'weight' => 'decimal:2',
        'is_discount' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'meta_data' => 'array',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if (empty($product->sku)) {
                $product->sku = 'PRD-' . strtoupper(Str::random(8));
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name') && empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    /**
     * Get categories for this product
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories');
    }

    /**
     * Get images for this product
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get primary image for this product
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true)
            ->when(
                fn($q) => $q->doesntExist(),
                fn($q) => $this->hasOne(ProductImage::class)->oldest()
            );
    }


    /**
     * Get cart items for this product
     */
    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get order details for this product
     */
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Scope for active products
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for discounted products
     */
    public function scopeDiscounted($query)
    {
        return $query->where('is_discount', true)->whereNotNull('discount_price');
    }

    /**
     * Get the final price (considering discount)
     */
    public function getFinalPriceAttribute()
    {
        return $this->is_discount && $this->discount_price ? $this->discount_price : $this->price;
    }

    /**
     * Get the discount percentage
     */
    public function getDiscountPercentageAttribute()
    {
        if (!$this->is_discount || !$this->discount_price) {
            return 0;
        }

        return round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    /**
     * Check if product is in stock
     */
    public function getInStockAttribute()
    {
        return $this->stock > 0;
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the image URL attribute
     * If path contains https, return as is, otherwise use asset helper
     */
    public function getImageAttribute()
    {
        $primaryImage = $this->primaryImage;
        
        if (!$primaryImage) {
            // Return default placeholder if no image
            return 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=400&fit=crop&crop=center';
        }
        
        $imagePath = $primaryImage->image_path;
        
        // If path starts with http/https, return as is
        if (Str::startsWith($imagePath, ['http://', 'https://'])) {
            return $imagePath;
        }
        
        // Otherwise, use asset helper for local files
        return asset('storage/' . $imagePath);
    }

    /**
     * Get the primary image URL attribute
     * Same logic as getImageAttribute but specifically for primary image
     */
    public function getPrimaryImageUrlAttribute()
    {
        return $this->image;
    }

    /**
     * Get all image URLs for the product
     */
    public function getImageUrlsAttribute()
    {
        return $this->images->map(function ($image) {
            $imagePath = $image->image_path;
            
            // If path starts with http/https, return as is
            if (Str::startsWith($imagePath, ['http://', 'https://'])) {
                return $imagePath;
            }
            
            // Otherwise, use asset helper for local files
            return asset('storage/' . $imagePath);
        })->toArray();
    }
}

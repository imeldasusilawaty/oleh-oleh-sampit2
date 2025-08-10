<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get addresses for this user
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get default address for this user
     */
    public function defaultAddress()
    {
        return $this->hasOne(Address::class)->where('is_default', true);
    }

    /**
     * Get cart items for this user
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get orders for this user
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get notifications for this user (admin)
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get count of unread notifications
     */
    public function getUnreadNotificationsCountAttribute()
    {
        return $this->notifications()->where('read', false)->count();
    }

    /**
     * Get cart total amount
     */
    public function getCartTotalAttribute()
    {
        return $this->carts->sum('total_price');
    }

    /**
     * Get cart items count
     */
    public function getCartCountAttribute()
    {
        return $this->carts->sum('quantity');
    }
}

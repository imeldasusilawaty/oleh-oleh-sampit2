<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'status',
        'amount',
        'transaction_id',
        'payment_type',
        'bank_account_id',
        'proof_of_payment',
        'payment_data',
        'notes',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_data' => 'array',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /**
     * Get the order that owns the payment
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the bank account for manual payments
     */
    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    /**
     * Check if payment is paid
     */
    public function getIsPaidAttribute()
    {
        return $this->status === 'paid';
    }

    /**
     * Check if payment is pending
     */
    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is expired
     */
    public function getIsExpiredAttribute()
    {
        return $this->status === 'expired' || ($this->expired_at && $this->expired_at->isPast());
    }

    /**
     * Get payment method display name
     */
    public function getPaymentMethodNameAttribute()
    {
        return match($this->payment_method) {
            'midtrans' => 'Midtrans',
            'manual' => 'Transfer Manual',
            'cod' => 'Cash on Delivery (COD)',
            default => ucfirst($this->payment_method)
        };
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'expired' => 'secondary',
            'cancelled' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Get proof of payment URL
     */
    public function getProofUrlAttribute()
    {
        return $this->proof_of_payment ? asset('storage/' . $this->proof_of_payment) : null;
    }

    /**
     * Scope for paid payments
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for specific payment method
     */
    public function scopeByMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }
}

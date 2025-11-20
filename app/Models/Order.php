<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id', 
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'quantity',
        'subtotal',
        'convenience_fee',
        'total_amount',
        'payment_status',
        'payment_method',
        'midtrans_transaction_id',
        'midtrans_order_id',
        'payment_data',
        'notes'
    ];

    protected $casts = [
        'payment_data' => 'array',
        'subtotal' => 'decimal:2',
        'convenience_fee' => 'decimal:2', 
        'total_amount' => 'decimal:2'
    ];

    /**
     * Relationship dengan produk
     */
    public function product()
    {
        return $this->belongsTo(Penjual::class, 'product_id');
    }

    /**
     * Status pembayaran constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED = 'expired';

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Get formatted total amount
     */
    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    /**
     * Get formatted subtotal
     */
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get formatted convenience fee
     */
    public function getFormattedConvenienceFeeAttribute()
    {
        return 'Rp ' . number_format($this->convenience_fee, 0, ',', '.');
    }

    /**
     * Check if order is paid
     */
    public function isPaid()
    {
        return $this->payment_status === self::STATUS_PAID;
    }

    /**
     * Check if order is pending
     */
    public function isPending()
    {
        return $this->payment_status === self::STATUS_PENDING;
    }

    /**
     * Get formatted payment method
     */
    public function getFormattedPaymentMethodAttribute()
    {
        if (!$this->payment_method) {
            return 'Qris (Nobu)';
        }
        
        return ucfirst(str_replace('_', ' ', $this->payment_method));
    }

    /**
     * Get product price per unit
     */
    public function getUnitPriceAttribute()
    {
        if ($this->quantity > 0) {
            return $this->subtotal / $this->quantity;
        }
        return $this->subtotal;
    }

    /**
     * Get formatted unit price
     */
    public function getFormattedUnitPriceAttribute()
    {
        return 'Rp ' . number_format($this->unit_price, 0, ',', '.');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'order_id',
        'tracking_token',
        'payment_token',
        'transaction_id',
        'payment_type',
        'gross_amount',
        'shipping_cost',
        'transaction_status',
        'order_status',
        'transaction_time',
        'confirmed_at',
        'payment_link_sent_at',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'items',
        'order_notes',
        'admin_notes',
        'courier',
        'tracking_number',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'items' => 'array',
        'transaction_time' => 'datetime',
        'confirmed_at' => 'datetime',
        'payment_link_sent_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'gross_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
    ];

    /**
     * Get items subtotal (excluding shipping)
     */
    public function getItemsSubtotalAttribute()
    {
        return $this->gross_amount - ($this->shipping_cost ?? 0);
    }

    /**
     * Get total amount including shipping cost (alias for gross_amount)
     */
    public function getTotalWithShippingAttribute()
    {
        return $this->gross_amount;
    }

    /**
     * Generate unique payment token
     */
    public function generatePaymentToken()
    {
        do {
            $token = \Illuminate\Support\Str::random(32);
        } while (self::where('payment_token', $token)->exists());

        $this->payment_token = $token;
        $this->save();

        return $token;
    }

    /**
     * Get payment link URL
     */
    public function getPaymentLinkAttribute()
    {
        if (!$this->payment_token) {
            return null;
        }

        return route('payment.page', ['token' => $this->payment_token]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'gateway',
        'stripe_session_id',
        'paypal_order_id',
        'paypal_transaction_id',
        'property_title',
        'property_description',
        'amount',
        'currency',
        'status',
        'user_id',
        'stripe_paid_at',
        'paypal_paid_at',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'user_id'        => 'integer',
        'stripe_paid_at' => 'datetime',
        'paypal_paid_at' => 'datetime',
    ];

    // Status constants — shared across stripe + paypal
    const STATUS_PENDING = 'pending';
    const STATUS_PAID    = 'paid';
    const STATUS_FAILED  = 'failed';

    // Gateway constants
    const GATEWAY_STRIPE = 'stripe';
    const GATEWAY_PAYPAL = 'paypal';

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isStripe(): bool
    {
        return $this->gateway === self::GATEWAY_STRIPE;
    }

    public function isPaypal(): bool
    {
        return $this->gateway === self::GATEWAY_PAYPAL;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

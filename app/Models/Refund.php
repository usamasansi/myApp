<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    //
    protected $fillable = ['payment_id', 'stripe_refund_id', 'amount', 'reason', 'status'];
    protected $casts    = ['amount' => 'integer'];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Human readable amount
    public function getAmountFormattedAttribute(): string
    {
        return '$' . number_format($this->amount / 100, 2);
    }
}

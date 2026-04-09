<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StripeCustomer extends Model
{
    //
    protected $fillable = ['user_id', 'stripe_customer_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

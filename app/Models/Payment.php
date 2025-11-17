<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id','transaction_id','amount','currency','provider','status','provider_response'];

    protected $casts = [
        'provider_response' => 'array',
    ];

    public function booking() {
        return $this->belongsTo(Booking::class);
    }

    public function webhooks() {
        return $this->hasMany(PaymentWebhook::class);
    }

    public function refunds() {
        return $this->hasMany(Refund::class);
    }

    public function transactions() {
        return $this->hasMany(Transaction::class);
    }
}


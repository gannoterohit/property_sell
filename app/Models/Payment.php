<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'gateway',
        'gateway_order_id',
        'idempotency_key',
        'transaction_id',
        'reference_id',
        'status',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function getPaymentTypeAttribute() {
        return $this->attributes['type'] ?? 'payment';
    }

    public function getMethodAttribute() {
        return $this->attributes['gateway'] ?? 'online';
    }
}

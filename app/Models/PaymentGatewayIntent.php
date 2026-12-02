<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGatewayIntent extends Model
{
    protected $fillable = [
        'order_id',
        'payment_type',
        'amount',
        'context',
        'status',
        'transaction_id',
        'payment_method',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'context' => 'array',
    ];
}

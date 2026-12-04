<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'description',
        'amount',
        'status',
        'payment_method',
        'gateway_transaction_id',
        'gateway_response',
        'gateway_status',
    ];

    protected function casts(): array
    {
        return [
            'gateway_response' => 'array',
            'amount' => 'decimal:2',
        ];
    }
}

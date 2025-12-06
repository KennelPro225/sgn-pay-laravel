<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_reference',
        'app_api_key_id',
        'sender_account',
        'receiver_account',
        'payment_provider',
        'currency',
        'fees',
        'amount',
        'net_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => \App\Enums\TransactionStatusEnum::class,
        ];
    }
}

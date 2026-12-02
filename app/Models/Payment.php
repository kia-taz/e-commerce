<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'provider',
        'provider_order_id',
        'provider_transaction_id',
        'payment_method',
        'amount',
        'currency',
        'status',
        'checkout_url',
        'payment_code',
        'payment_details',
        'paid_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'payment_details' => 'array',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    // Pembayaran ini terkait dengan satu pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderAddress extends Model
{
    use HasFactory;

    // Tabel snapshot hanya menggunakan created_at
    public const UPDATED_AT = null;

    protected $fillable = [
        'source_address_id',
        'recipient_name',
        'recipient_phone',
        'province',
        'city',
        'distric',
        'subdistric',
        'postal_code',
        'address_line',
        'destination_provider',
        'destination_code',
    ];

    // Alamat asal yang dipilih pelanggan
    public function sourceAddress(): BelongsTo
    {
        return $this->belongsTo(
            Address::class,
            'source_address_id'
        );
    }

    // Pesanan yang menggunakan snapshot alamat ini
    public function order(): HasOne
    {
        return $this->hasOne(
            Order::class,
            'order_address_id'
        );
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'order_address_id',
        'status',
        'subtotal',
        'discount_amount',
        'shipping_cost',
        'grand_total',
        'customer_note',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'shipping_cost' => 'integer',
            'grand_total' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    // Pesanan dimiliki oleh satu pelanggan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Pesanan menggunakan satu snapshot alamat
    public function orderAddress(): BelongsTo
    {
        return $this->belongsTo(
            OrderAddress::class,
            'order_address_id'
        );
    }

    // Pesanan memiliki banyak rincian barang
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Pesanan dapat memiliki beberapa percobaan pembayaran
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Pesanan memiliki maksimal satu pengiriman
    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'shipping_provider',
        'provider_shipment_id',
        'courier_code',
        'courier_name',
        'service_code',
        'tracking_number',
        'shipping_label_path',
        'status',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    // Pengiriman ini terkait dengan satu pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_name',
        'sku',
        'size',
        'color',
        'unit_price',
        'quantity',
        'subtotal',
        'weight_gram',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'subtotal' => 'integer',
            'weight_gram' => 'integer',
        ];
    }

    // Item ini milik satu pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Referensi produk asal
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Referensi varian asal
    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }
}
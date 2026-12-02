<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'status',
        'is_featured',
    ];

    // Harga terendah dari varian aktif (untuk "Mulai dari ...")
    public function getLowestPriceAttribute(): ?int
    {
        return $this->variants->where('is_active', true)->min('price');
    }

    public function getHasMultiplePricesAttribute(): bool
    {
        return $this->variants->where('is_active', true)->pluck('price')->unique()->count() > 1;
    }

    public function getInStockAttribute(): bool
    {
        return $this->variants->where('is_active', true)->sum('stock') > 0;
    }

    // Produk termasuk dalam satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Produk memiliki banyak foto
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    // Produk memiliki banyak varian
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
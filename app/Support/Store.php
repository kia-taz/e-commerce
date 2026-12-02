<?php

namespace App\Support;

/** Helper kecil untuk tampilan toko, supaya tidak perlu mengubah Model milikmu. */
class Store
{
    public static function imageUrl($image): ?string
    {
        if (! $image) {
            return null;
        }
        $path = $image->image_path;

        return str_starts_with($path, 'images/') ? asset($path) : asset('storage/'.$path);
    }

    private static function key($v): string
    {
        return mb_strtolower(trim((string) $v));
    }

    /** Foto utama/umum produk (tanpa warna). Kalau semua foto berwarna, pakai semuanya. */
    public static function generalImages($product)
    {
        $general = $product->images->filter(fn ($i) => self::key($i->color ?? '') === '')->values();

        return $general->isNotEmpty() ? $general : $product->images->values();
    }

    public static function mainImage($product)
    {
        return self::generalImages($product)->first();
    }

    /** Foto khusus satu warna (kosong kalau tidak ada). */
    public static function imagesForColor($product, $color)
    {
        if (self::key($color) === '') {
            return collect();
        }

        return $product->images->filter(fn ($i) => self::key($i->color ?? '') === self::key($color))->values();
    }

    /** Foto terbaik untuk satu warna; kalau warna itu tidak punya foto, pakai foto utama. */
    public static function imageForColor($product, $color)
    {
        $list = self::imagesForColor($product, $color);

        return $list->isNotEmpty() ? $list->first() : self::mainImage($product);
    }

    public static function lowestPrice($product): ?int
    {
        return $product->variants->where('is_active', true)->min('price');
    }

    public static function hasMultiplePrices($product): bool
    {
        return $product->variants->where('is_active', true)->pluck('price')->unique()->count() > 1;
    }

    public static function inStock($product): bool
    {
        return $product->variants->where('is_active', true)->sum('stock') > 0;
    }
}

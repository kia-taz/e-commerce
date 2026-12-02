<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Keranjang belanja milik pelanggan yang sedang login.
 * Disimpan di tabel carts + cart_items, jadi tidak hilang saat pindah perangkat.
 */
class UserCart
{
    private function cartId(bool $create = false): ?int
    {
        $userId = Auth::id();
        if (! $userId) {
            return null;
        }

        $id = DB::table('carts')->where('user_id', $userId)->value('id');
        if (! $id && $create) {
            $id = DB::table('carts')->insertGetId(['user_id' => $userId, 'created_at' => now(), 'updated_at' => now()]);
        }

        return $id ?: null;
    }

    public function count(): int
    {
        $id = $this->cartId();

        return $id ? (int) DB::table('cart_items')->where('cart_id', $id)->sum('quantity') : 0;
    }

    public function quantityOf(int $variantId): int
    {
        $id = $this->cartId();

        return $id ? (int) DB::table('cart_items')->where('cart_id', $id)->where('product_variant_id', $variantId)->value('quantity') : 0;
    }

    /** Menetapkan jumlah (0 = hapus dari keranjang). */
    public function set(int $variantId, int $qty): void
    {
        $id = $this->cartId($qty > 0);
        if (! $id) {
            return;
        }

        if ($qty <= 0) {
            DB::table('cart_items')->where('cart_id', $id)->where('product_variant_id', $variantId)->delete();

            return;
        }

        $exists = DB::table('cart_items')->where('cart_id', $id)->where('product_variant_id', $variantId)->exists();
        if ($exists) {
            DB::table('cart_items')->where('cart_id', $id)->where('product_variant_id', $variantId)
                ->update(['quantity' => $qty, 'updated_at' => now()]);
        } else {
            DB::table('cart_items')->insert([
                'cart_id' => $id, 'product_variant_id' => $variantId, 'quantity' => $qty,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function remove(int $variantId): void
    {
        $this->set($variantId, 0);
    }

    public function clear(): void
    {
        $id = $this->cartId();
        if ($id) {
            DB::table('cart_items')->where('cart_id', $id)->delete();
        }
    }

    /**
     * Isi keranjang lengkap dengan varian & produk. Item yang sudah tidak tersedia
     * dibuang otomatis, dan jumlahnya dibatasi sesuai stok.
     */
    public function items(): Collection
    {
        $id = $this->cartId();
        if (! $id) {
            return collect();
        }

        $rows = CartItem::with(['variant.product.images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('cart_id', $id)->orderBy('id')->get();

        $max = (int) config('shop.max_qty', 10);
        $items = collect();

        foreach ($rows as $row) {
            $variant = $row->variant;
            $product = $variant?->product;

            if (! $variant || ! $variant->is_active || ! $product || $product->status !== 'active' || $variant->stock < 1) {
                $this->remove($row->product_variant_id);
                continue;
            }

            $qty = max(1, min((int) $row->quantity, $variant->stock, $max));
            if ($qty !== (int) $row->quantity) {
                $this->set($variant->id, $qty);
            }

            $items->push((object) [
                'variant' => $variant,
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $variant->price * $qty,
            ]);
        }

        return $items;
    }

    /** Ongkir standar (tanpa tahu alamat). Perhitungan sebenarnya: StoreSettings::shippingCost(). */
    public function shippingFor(int $subtotal): int
    {
        return \App\Support\StoreSettings::shippingCost($subtotal, 0, null);
    }
}

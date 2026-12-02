<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Services\UserCart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(UserCart $cart): View
    {
        $items = $cart->items();
        $subtotal = (int) $items->sum('subtotal');

        return view('storefront.cart', [
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }

    public function store(Request $request, UserCart $cart): RedirectResponse
    {
        $max = config('shop.max_qty');

        $data = $request->validate([
            'variant_id' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:1', 'max:'.$max],
        ], [
            'variant_id.required' => 'Pilih dulu varian (warna / ukuran) yang kamu mau.',
        ]);

        $variant = ProductVariant::with('product')->where('is_active', true)->find($data['variant_id']);

        if (! $variant || $variant->product?->status !== 'active') {
            return back()->withErrors(['variant_id' => 'Produk ini sedang tidak tersedia.']);
        }
        if ($variant->stock < 1) {
            return back()->withErrors(['variant_id' => 'Maaf, stok varian ini sedang habis.']);
        }

        $qty = min($cart->quantityOf($variant->id) + $data['qty'], $variant->stock, $max);
        $cart->set($variant->id, $qty);

        return back()->with('cart_added', $variant->product->name.' masuk ke keranjang.');
    }

    /** Simpan produk yang dipilih untuk di-checkout, lalu lanjut ke halaman checkout. */
    public function select(Request $request, UserCart $cart): RedirectResponse
    {
        $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['integer'],
        ], [
            'items.required' => 'Pilih minimal satu produk untuk di-checkout.',
            'items.min' => 'Pilih minimal satu produk untuk di-checkout.',
        ]);

        // Hanya produk yang benar-benar ada di keranjang milik pengguna ini
        $ids = $cart->items()->pluck('variant.id')->map(fn ($id) => (int) $id)
            ->intersect(array_map('intval', $request->input('items')))->values()->all();

        if (! $ids) {
            return redirect()->route('cart.index')->withErrors(['items' => 'Pilih minimal satu produk untuk di-checkout.']);
        }

        session(['checkout_variants' => $ids]);

        return redirect()->route('checkout.show');
    }

    public function update(Request $request, int $variant, UserCart $cart): RedirectResponse
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:1', 'max:'.config('shop.max_qty')]]);
        $cart->set($variant, $data['qty']);

        return redirect()->route('cart.index');
    }

    public function destroy(int $variant, UserCart $cart): RedirectResponse
    {
        $cart->remove($variant);

        return redirect()->route('cart.index')->with('status', 'Produk dihapus dari keranjang.');
    }
}

<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Services\PaymentService;
use App\Services\UserCart;
use App\Support\StoreSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /** Produk di keranjang yang dipilih untuk di-checkout (disimpan di session oleh CartController@select). */
    private function selectedItems(UserCart $cart)
    {
        $ids = array_map('intval', session('checkout_variants', []));

        return $cart->items()->filter(fn ($item) => in_array((int) $item->variant->id, $ids, true))->values();
    }

    
    public function show(Request $request, UserCart $cart, PaymentService $payments): View|RedirectResponse
    {
        // Periksa status akun pelanggan
        if ($request->user()->status !== 'active') {
            return back()->with(
                'error',
                'Akun kamu sedang dibatasi dan belum dapat melakukan checkout. Silakan hubungi admin.'
            );
        }

        $items = $this->selectedItems($cart);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Pilih dulu produk yang mau di-checkout ya.');
        }

        $addresses = Address::where('user_id', $request->user()->id)->orderByDesc('is_default')->orderBy('id')->get();
        if ($addresses->isEmpty()) {
            return redirect()->route('addresses.create', ['next' => 'checkout'])
                ->with('status', 'Isi alamat pengirimanmu dulu. Cukup sekali, nanti tersimpan untuk belanja berikutnya.');
        }

        $subtotal = (int) $items->sum('subtotal');
        $grams = $this->totalGrams($items);

        // Ongkir untuk tiap alamat tersimpan (bergantung provinsi tujuan dan berat)
        $shipByAddress = $addresses->mapWithKeys(fn ($a) => [$a->id => StoreSettings::shippingCost($subtotal, $grams, $a->province)]);
        $selectedId = (int) old('address_id', $addresses->firstWhere('is_default', true)?->id ?? $addresses->first()->id);
        $shipping = (int) ($shipByAddress[$selectedId] ?? $shipByAddress->first());

        return view('storefront.checkout', [
            'items' => $items,
            'addresses' => $addresses,
            'selectedId' => $selectedId,
            'shipByAddress' => $shipByAddress,
            'groups' => $payments->groups(),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $subtotal + $shipping,
        ]);
    }

    private function totalGrams($items): int
    {
        return (int) $items->sum(fn ($i) => (int) ($i->variant->weight_gram ?? 0) * $i->qty);
    }

    public function store(Request $request, UserCart $cart, PaymentService $payments): RedirectResponse
    {
        // Periksa status akun sebelum membuat pesanan
        if ($request->user()->status !== 'active') {
            return back()->with(
                'error',
                'Akun kamu sedang dibatasi dan belum dapat melakukan checkout. Silakan hubungi admin.'
            );
        }

        $items = $this->selectedItems($cart);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Pilih dulu produk yang mau di-checkout ya.');
        }

        $user = $request->user();

        $data = $request->validate([
            'address_id' => ['required', 'integer'],
            'payment_method' => ['required', 'string'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'address_id.required' => 'Pilih alamat pengiriman dulu ya.',
            'payment_method.required' => 'Pilih metode pembayaran dulu ya.',
        ]);

        $address = Address::where('user_id', $user->id)->find($data['address_id']);
        if (! $address) {
            throw ValidationException::withMessages(['address_id' => 'Alamat tidak ditemukan. Pilih alamat lain.']);
        }
        if (! array_key_exists($data['payment_method'], $payments->methods())) {
            throw ValidationException::withMessages(['payment_method' => 'Metode pembayaran tidak dikenal.']);
        }

        $order = DB::transaction(function () use ($items, $data, $cart, $user, $address, $payments) {
            // Kunci varian supaya stok tidak "kebablasan" kalau ada pembeli lain
            $locked = ProductVariant::whereIn('id', $items->pluck('variant.id'))->lockForUpdate()->get()->keyBy('id');

            foreach ($items as $item) {
                $variant = $locked->get($item->variant->id);
                if (! $variant || $variant->stock < $item->qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$item->product->name} ({$item->variant->variant_name}) tidak cukup. Cek lagi keranjangmu ya.",
                    ]);
                }
            }

            // Salinan alamat di saat pesanan dibuat (alamat tersimpan boleh diubah belakangan)
            $orderAddressId = DB::table('order_addresses')->insertGetId([
                'source_address_id' => $address->id,
                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->num_phone,
                'province' => $address->province,
                'city' => $address->city,
                'distric' => $address->district,
                'subdistric' => $address->subdistrict,
                'postal_code' => $address->postal_code ? Str::limit($address->postal_code, 10, '') : null,
                'address_line' => $address->address_line,
                'created_at' => now(),
            ]);

            $subtotal = (int) $items->sum('subtotal');
            $shipping = StoreSettings::shippingCost($subtotal, $this->totalGrams($items), $address->province);

            $order = new Order();
            $order->forceFill([
                'order_number' => $this->newOrderNumber(),
                'user_id' => $user->id,
                'order_address_id' => $orderAddressId,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_cost' => $shipping,
                'grand_total' => $subtotal + $shipping,
                'customer_note' => $data['note'] ?? null,
            ])->save();

            foreach ($items as $item) {
                $v = $item->variant;
                (new OrderItem())->forceFill([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'product_variant_id' => $v->id,
                    'product_name' => $item->product->name,
                    'variant_name' => $v->variant_name,
                    'sku' => $v->sku,
                    'size' => $v->size,
                    'color' => $v->color,
                    'unit_price' => $v->price,
                    'quantity' => $item->qty,
                    'subtotal' => $item->subtotal,
                    'weight_gram' => $v->weight_gram ?? 0,
                    'image_path' => \App\Support\Store::imageForColor($item->product, $v->color)?->image_path,
                ])->save();
                $locked->get($v->id)->decrement('stock', $item->qty);
            }

            $payments->createFor($order, $data['payment_method']);

            return $order;
        });

        // Hanya produk yang dipesan yang keluar dari keranjang; sisanya tetap tersimpan
        foreach ($items as $item) {
            $cart->remove($item->variant->id);
        }
        session()->forget('checkout_variants');

        return redirect()->route('orders.show', $order->order_number)->with('order_created', true);
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'KK'.now()->format('ymd').'-'.strtoupper(Str::random(4));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}

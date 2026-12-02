<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\StoreSettings;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const SERVICES = ['JNE', 'J&T', 'SiCepat', 'Pos Indonesia', 'AnterAja'];
    private const NOTIFY = ['notify_orders' => 'Pesanan baru', 'notify_payments' => 'Pembayaran berhasil', 'notify_stock' => 'Stok menipis', 'notify_reviews' => 'Ulasan baru'];

    public function index()
    {
        $s = Setting::pluck('value', 'key');

        return view('admin.settings.index', [
            'activeServices' => json_decode($s['shipping_services'] ?? '[]', true) ?: [],
            'services' => self::SERVICES,
            'notify' => self::NOTIFY,
            'notifyOn' => collect(array_keys(self::NOTIFY))->filter(fn ($k) => ($s[$k] ?? '1') === '1')->all(),
            'groups' => config('payment.groups'),
            'activePayments' => StoreSettings::activePayments(),
            'zones' => StoreSettings::zones(),
            'driver' => config('payment.driver'),
        ]);
    }

    public function update(Request $r)
    {
        $paymentKeys = collect(config('payment.groups'))->flatMap(fn ($g) => array_keys($g['methods']))->all();

        $data = $r->validate([
            'store_name' => ['required', 'max:100'],
            'store_email' => ['nullable', 'email', 'max:255'],
            'store_whatsapp' => ['nullable', 'regex:/^[0-9+\s\-]{8,20}$/'],
            'store_phone' => ['nullable', 'max:30'],
            'store_address' => ['nullable', 'max:500'],
            'origin_city' => ['nullable', 'max:100'],
            'shipping_flat' => ['required', 'integer', 'min:0', 'max:100000000'],
            'shipping_extra_per_kg' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'free_shipping_min' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'zone_province' => ['nullable', 'array'],
            'zone_province.*' => ['nullable', 'string', 'max:100'],
            'zone_cost' => ['nullable', 'array'],
            'zone_cost.*' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'shipping_services' => ['nullable', 'array'],
            'shipping_services.*' => ['in:'.implode(',', self::SERVICES)],
            'payment_methods' => ['required', 'array', 'min:1'],
            'payment_methods.*' => ['in:'.implode(',', $paymentKeys)],
        ], [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_whatsapp.regex' => 'Nomor WhatsApp hanya berisi angka (contoh: 081234567890).',
            'shipping_flat.required' => 'Ongkos kirim standar wajib diisi (isi 0 kalau gratis).',
            'payment_methods.required' => 'Pilih minimal satu metode pembayaran.',
            'payment_methods.min' => 'Pilih minimal satu metode pembayaran.',
        ], [
            'store_email' => 'email toko',
            'shipping_flat' => 'ongkos kirim standar',
            'free_shipping_min' => 'batas gratis ongkir',
            'shipping_extra_per_kg' => 'tambahan per kg',
        ]);

        foreach (['store_name', 'store_email', 'store_whatsapp', 'store_phone', 'store_address', 'origin_city'] as $k) {
            Setting::put($k, $data[$k] ?? null);
        }

        Setting::put('shipping_flat', (int) $data['shipping_flat']);
        Setting::put('shipping_extra_per_kg', (int) ($data['shipping_extra_per_kg'] ?? 0));
        Setting::put('free_shipping_min', (int) ($data['free_shipping_min'] ?? 0));

        $zones = [];
        foreach (($data['zone_province'] ?? []) as $i => $province) {
            $province = trim((string) $province);
            if ($province !== '') {
                $zones[] = ['province' => $province, 'cost' => (int) ($data['zone_cost'][$i] ?? 0)];
            }
        }
        Setting::put('shipping_zones', $zones);

        Setting::put('shipping_services', array_values($data['shipping_services'] ?? []));
        Setting::put('payment_methods', array_values($data['payment_methods']));
        foreach (array_keys(self::NOTIFY) as $k) {
            Setting::put($k, $r->boolean($k) ? '1' : '0');
        }

        return redirect()->route('admin.settings.index')->with('ok', 'Pengaturan disimpan. Toko langsung memakai pengaturan baru.');
    }
}

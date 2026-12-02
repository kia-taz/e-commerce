<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Satu-satunya tempat membaca pengaturan toko. Nilainya diatur dari admin (menu Pengaturan)
 * dan tersimpan di tabel `settings`. Kalau belum pernah diisi, dipakai nilai awal dari config/shop.php.
 */
class StoreSettings
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = Setting::pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                self::$cache = []; // tabel belum ada / database mati: pakai nilai awal
            }
        }

        return self::$cache;
    }

    public static function get(string $key, $default = null)
    {
        $v = self::all()[$key] ?? null;

        return ($v === null || $v === '') ? $default : $v;
    }

    // ---------- Identitas toko ----------
    public static function name(): string
    {
        return (string) self::get('store_name', config('shop.name', 'Kait & Khad'));
    }

    public static function email(): ?string
    {
        return self::get('store_email');
    }

    public static function phone(): ?string
    {
        return self::get('store_phone');
    }

    public static function address(): ?string
    {
        return self::get('store_address');
    }

    /** Nomor WhatsApp siap pakai untuk wa.me (hanya angka, awalan 62). */
    public static function whatsapp(): string
    {
        $n = preg_replace('/\D+/', '', (string) self::get('store_whatsapp', config('shop.whatsapp')));

        if (str_starts_with($n, '0')) {
            $n = '62'.substr($n, 1);
        } elseif (str_starts_with($n, '8')) {
            $n = '62'.$n;
        }

        return $n;
    }

    // ---------- Ongkir ----------
    public static function baseShipping(): int
    {
        return (int) self::get('shipping_flat', config('shop.shipping_flat'));
    }

    public static function extraPerKg(): int
    {
        return (int) self::get('shipping_extra_per_kg', 0);
    }

    /** 0 = tidak ada gratis ongkir. */
    public static function freeShippingMin(): int
    {
        return (int) self::get('free_shipping_min', config('shop.free_shipping_min'));
    }

    /** Tarif khusus per provinsi: [['province' => 'Kalimantan Timur', 'cost' => 20000], ...] */
    public static function zones(): array
    {
        $z = json_decode((string) self::get('shipping_zones', '[]'), true);

        return is_array($z) ? array_values(array_filter($z, fn ($r) => ! empty($r['province']))) : [];
    }

    /**
     * Ongkir untuk satu pesanan.
     * = tarif provinsi tujuan (atau tarif standar) + tambahan per kg untuk setiap kg setelah kg pertama.
     * Gratis kalau subtotal mencapai batas gratis ongkir.
     */
    public static function shippingCost(int $subtotal, int $grams, ?string $province): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        $free = self::freeShippingMin();
        if ($free > 0 && $subtotal >= $free) {
            return 0;
        }

        $base = self::baseShipping();
        $dest = mb_strtolower(trim((string) $province));
        if ($dest !== '') {
            foreach (self::zones() as $zone) {
                $p = mb_strtolower(trim($zone['province']));
                if ($p !== '' && ($dest === $p || str_contains($dest, $p) || str_contains($p, $dest))) {
                    $base = (int) $zone['cost'];
                    break;
                }
            }
        }

        $kg = max(1, (int) ceil($grams / 1000));

        return $base + self::extraPerKg() * ($kg - 1);
    }

    // ---------- Pembayaran ----------
    /** Kunci metode bayar yang diaktifkan admin. null = belum diatur (semua aktif). */
    public static function activePayments(): ?array
    {
        $m = json_decode((string) self::get('payment_methods', ''), true);

        return is_array($m) && $m ? array_values($m) : null;
    }
}

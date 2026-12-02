<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Pembayaran: QRIS, Virtual Account, dan E-Wallet.
 *
 * Saat ini memakai driver "sandbox" (simulasi). Untuk toko sungguhan, buat pembayaran lewat
 * API penyedia (Midtrans/Xendit/Tripay) di createFor() lalu isi payment_code / checkout_url,
 * dan tandai lunas dari webhook penyedia lewat markPaid().
 */
class PaymentService
{
    /** Semua kunci metode yang valid: ['va_bca' => ['group' => 'va', 'type' => 'va', 'label' => 'BCA'], ...] */
    /** Kelompok metode bayar yang aktif (diatur admin di menu Pengaturan). */
    public function groups(): array
    {
        $active = \App\Support\StoreSettings::activePayments(); // null = semua aktif
        $out = [];
        foreach (config('payment.groups') as $key => $group) {
            $methods = $active === null ? $group['methods'] : array_intersect_key($group['methods'], array_flip($active));
            if ($methods) {
                $group['methods'] = $methods;
                $out[$key] = $group;
            }
        }

        return $out;
    }

    public function methods(): array
    {
        $out = [];
        foreach ($this->groups() as $groupKey => $group) {
            foreach ($group['methods'] as $key => $label) {
                $out[$key] = ['group' => $groupKey, 'type' => $group['type'], 'label' => $label];
            }
        }

        return $out;
    }

    public function createFor(object $order, string $methodKey): int
    {
        $method = $this->methods()[$methodKey] ?? null;
        if (! $method) {
            throw ValidationException::withMessages(['payment_method' => 'Pilih metode pembayaran dulu ya.']);
        }
        if (config('payment.driver') !== 'sandbox') {
            throw ValidationException::withMessages(['payment_method' => 'Pembayaran belum aktif. Silakan hubungi toko.']);
        }

        $code = null;
        if ($method['type'] === 'va') {
            $prefix = config('payment.sandbox_va_prefix')[$methodKey] ?? '88';
            $code = $prefix.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT).random_int(1000, 9999);
        }

        $label = match ($method['type']) {
            'va' => $method['label'].' Virtual Account',
            'qris' => 'QRIS',
            default => $method['label'],
        };

        return DB::table('payments')->insertGetId([
            'order_id' => $order->id,
            'provider' => config('payment.driver'),
            'provider_order_id' => $order->order_number,
            'payment_method' => $methodKey,
            'amount' => $order->grand_total,
            'status' => 'pending',
            'payment_code' => $code,
            'payment_details' => json_encode([
                'type' => $method['type'],
                'label' => $label,
                'sandbox' => true,
                'expires_at' => now()->addHours((int) config('payment.expire_hours'))->toIso8601String(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function details(?Payment $payment): array
    {
        $d = $payment?->payment_details;
        if (is_string($d)) {
            $d = json_decode($d, true);
        }

        return is_array($d) ? $d : [];
    }

    public function markPaid(Order $order): void
    {
        DB::transaction(function () use ($order) {
            DB::table('payments')->where('order_id', $order->id)->where('status', 'pending')
                ->update(['status' => 'paid', 'paid_at' => now(), 'updated_at' => now()]);
            DB::table('orders')->where('id', $order->id)->where('status', 'pending')
                ->update(['status' => 'processing', 'updated_at' => now()]);
        });
    }

    /** Pembayaran yang lewat batas waktu: pesanan dibatalkan dan stok dikembalikan. */
    public function expireIfNeeded(Order $order): bool
    {
        if ($order->status !== 'pending') {
            return false;
        }

        $payment = $order->payments->sortByDesc('id')->first();
        if (! $payment || $payment->status !== 'pending') {
            return false;
        }

        $expires = $this->details($payment)['expires_at'] ?? null;
        if (! $expires || now()->lt($expires)) {
            return false;
        }

        DB::transaction(function () use ($order, $payment) {
            DB::table('payments')->where('id', $payment->id)->update(['status' => 'expired', 'updated_at' => now()]);
            DB::table('orders')->where('id', $order->id)->update(['status' => 'cancelled', 'cancelled_at' => now(), 'updated_at' => now()]);
            foreach (DB::table('order_items')->where('order_id', $order->id)->whereNotNull('product_variant_id')->get() as $item) {
                DB::table('product_variants')->where('id', $item->product_variant_id)->increment('stock', $item->quantity);
            }
        });

        $order->status = 'cancelled';

        return true;
    }
}

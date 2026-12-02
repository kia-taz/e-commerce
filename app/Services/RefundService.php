<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Refund;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Aturan refund:
 *  - hanya untuk pesanan yang sudah dibayar dan belum selesai / dibatalkan
 *  - boleh jika barang BELUM dikirim, ATAU masih dalam 24 jam sejak pembayaran (lihat config/refund.php)
 */
class RefundService
{
    private const SHIPPED_STATUSES = ['shipped', 'in transit', 'delivered', 'failed', 'returned'];

    /** Apakah barang sudah keluar dari toko (dikirim)? */
    public function isShipped(Order $order): bool
    {
        $order->loadMissing('shipment');

        return $order->status === 'shipped'
            || ($order->shipment && in_array($order->shipment->status, self::SHIPPED_STATUSES, true));
    }

    /** @return array{ok:bool, reason:?string, info:?string, deadline:?Carbon, shipped:bool, within:bool, paid:bool, payment:mixed} */
    public function eligibility(Order $order): array
    {
        $order->loadMissing(['payments', 'shipment']);
        $payment = $order->payments->where('status', 'paid')->sortByDesc('id')->first();
        $base = ['ok' => false, 'reason' => null, 'info' => null, 'deadline' => null, 'shipped' => false, 'within' => false, 'paid' => (bool) $payment, 'payment' => $payment];

        if (! $payment || ! $payment->paid_at) {
            return array_merge($base, ['reason' => 'Pesanan ini belum dibayar.']);
        }
        if ($order->status === 'cancelled') {
            return array_merge($base, ['reason' => 'Pesanan sudah dibatalkan.']);
        }
        if ($order->status === 'completed' || optional($order->shipment)->status === 'delivered') {
            return array_merge($base, ['reason' => 'Pesanan sudah selesai (barang sudah diterima).']);
        }
        if (Refund::where('order_id', $order->id)->whereIn('status', ['requested', 'approved'])->exists()) {
            return array_merge($base, ['reason' => 'Sudah ada permintaan refund untuk pesanan ini.']);
        }

        $hours = (int) config('refund.window_hours', 24);
        $deadline = Carbon::parse($payment->paid_at)->addHours($hours);
        $within = now()->lte($deadline);
        $shipped = $this->isShipped($order);
        $ok = config('refund.rule', 'or') === 'and' ? (! $shipped && $within) : (! $shipped || $within);

        $state = array_merge($base, ['deadline' => $deadline, 'shipped' => $shipped, 'within' => $within]);

        if (! $ok) {
            return array_merge($state, ['reason' => $shipped
                ? "Pesanan sudah dikirim dan melewati batas {$hours} jam sejak pembayaran."
                : "Batas waktu refund {$hours} jam sejak pembayaran sudah lewat."]);
        }

        $info = $shipped
            ? 'Pesanan sudah dikirim, tapi refund masih bisa diajukan sampai '.$deadline->format('d/m/Y H:i')." ({$hours} jam setelah pembayaran)."
            : 'Refund bisa diajukan selama pesanan belum dikirim.';

        return array_merge($state, ['ok' => true, 'info' => $info]);
    }

    public function latestFor(Order $order): ?Refund
    {
        return Refund::where('order_id', $order->id)->latest('id')->first();
    }

    /** Pelanggan mengajukan refund. */
    public function request(Order $order, int $userId, string $reason, ?string $note): Refund
    {
        return DB::transaction(function () use ($order, $userId, $reason, $note) {
            // kunci baris pesanan supaya tidak terajukan dua kali
            DB::table('orders')->where('id', $order->id)->lockForUpdate()->first();

            $state = $this->eligibility($order->fresh(['payments', 'shipment']));
            if (! $state['ok']) {
                throw ValidationException::withMessages(['refund' => $state['reason'] ?? 'Refund tidak bisa diajukan.']);
            }

            return Refund::create([
                'order_id' => $order->id,
                'payment_id' => $state['payment']->id,
                'user_id' => $userId,
                'amount' => (int) $order->grand_total,
                'reason' => $reason,
                'note' => $note,
                'status' => 'requested',
            ]);
        });
    }

    /** Admin menyetujui: pembayaran ditandai refunded, pesanan dibatalkan, stok dikembalikan jika belum dikirim. */
    public function approve(Refund $refund, ?int $adminId, ?string $note): bool
    {
        return DB::transaction(function () use ($refund, $adminId, $note) {
            $row = DB::table('refunds')->where('id', $refund->id)->lockForUpdate()->first();
            if (! $row || $row->status !== 'requested') {
                throw ValidationException::withMessages(['refund' => 'Permintaan refund ini sudah diproses.']);
            }

            $order = Order::with('shipment')->findOrFail($refund->order_id);
            $shipped = $this->isShipped($order);

            DB::table('refunds')->where('id', $refund->id)->update([
                'status' => 'approved', 'admin_note' => $note, 'processed_by' => $adminId,
                'processed_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('payments')->where('id', $refund->payment_id)->update(['status' => 'refunded', 'updated_at' => now()]);
            DB::table('orders')->where('id', $order->id)->update(['status' => 'cancelled', 'cancelled_at' => now(), 'updated_at' => now()]);

            if (! $shipped) {
                foreach (DB::table('order_items')->where('order_id', $order->id)->whereNotNull('product_variant_id')->get() as $item) {
                    DB::table('product_variants')->where('id', $item->product_variant_id)->increment('stock', $item->quantity);
                }
                if ($order->shipment) {
                    DB::table('shipments')->where('order_id', $order->id)->update(['status' => 'cancelled', 'updated_at' => now()]);
                }
            }

            return ! $shipped; // true = stok dikembalikan otomatis
        });
    }

    public function reject(Refund $refund, ?int $adminId, string $note): void
    {
        DB::transaction(function () use ($refund, $adminId, $note) {
            $row = DB::table('refunds')->where('id', $refund->id)->lockForUpdate()->first();
            if (! $row || $row->status !== 'requested') {
                throw ValidationException::withMessages(['refund' => 'Permintaan refund ini sudah diproses.']);
            }

            DB::table('refunds')->where('id', $refund->id)->update([
                'status' => 'rejected', 'admin_note' => $note, 'processed_by' => $adminId,
                'processed_at' => now(), 'updated_at' => now(),
            ]);
        });
    }
}

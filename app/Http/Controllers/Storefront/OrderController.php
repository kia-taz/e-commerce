<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request, PaymentService $payments): View
    {
        $orders = Order::with(['items', 'payments'])
            ->where('user_id', $request->user()->id)->latest()->get();

        // Pesanan yang pembayarannya sudah lewat batas waktu dibatalkan otomatis
        $orders->each(fn ($o) => $payments->expireIfNeeded($o));

        return view('storefront.orders', compact('orders'));
    }

    public function show(Request $request, Order $order, PaymentService $payments, \App\Services\RefundService $refunds): View
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        $order->load(['items', 'orderAddress', 'payments', 'shipment']);
        $payments->expireIfNeeded($order);

        $payment = $order->payments->sortByDesc('id')->first();

        return view('storefront.order', [
            'order' => $order,
            'payment' => $payment,
            'details' => $payments->details($payment),
            'sandbox' => config('payment.driver') === 'sandbox',
            'refund' => \Illuminate\Support\Facades\Schema::hasTable('refunds') ? $refunds->latestFor($order) : null,
            'eligibility' => \Illuminate\Support\Facades\Schema::hasTable('refunds') ? $refunds->eligibility($order) : ['ok' => false, 'reason' => null, 'info' => null, 'paid' => false],
        ]);
    }

    /** Hanya untuk mode simulasi: menandai pesanan sudah dibayar. */
    public function simulatePay(Request $request, Order $order, PaymentService $payments): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id && config('payment.driver') === 'sandbox', 404);

        $payments->markPaid($order);

        return redirect()->route('orders.show', $order->order_number)->with('status', 'Simulasi: pembayaran berhasil. Pesananmu mulai diproses.');
    }
}

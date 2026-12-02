<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $q = Payment::with('order')->latest();
        if ($k = $r->q) {
            $q->where(fn ($w) => $w->where('provider_order_id', 'like', "%$k%")
                ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%$k%")));
        }
        if ($r->status) $q->where('status', $r->status);
        if ($r->method) $q->where('payment_method', $r->method);

        return view('admin.payments.index', [
            'payments' => $q->paginate(8)->withQueryString(),
            'counts' => Payment::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'methods' => Payment::select('payment_method')->distinct()->orderBy('payment_method')->pluck('payment_method'),
        ]);
    }

    public function show(Payment $payment)
    {
        $payment->load('order.user');

        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $r, Payment $payment)
    {
        $data = $r->validate(['status' => ['required', 'in:pending,paid,failed,expired']]);

        $payment->update([
            'status' => $data['status'],
            'paid_at' => $data['status'] === 'paid' ? ($payment->paid_at ?? now()) : null,
        ]);

        // Pembayaran lunas: pesanan yang masih pending lanjut diproses
        if ($data['status'] === 'paid' && $payment->order && $payment->order->status === 'pending') {
            $payment->order->update(['status' => 'processing']);
        }

        return back()->with('ok', 'Status pembayaran diperbarui.');
    }
}

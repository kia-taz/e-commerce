<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Order, Shipment};
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public const STATUSES = ['pending' => 'Pending', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];

    public function index(Request $r)
    {
        $q = Order::with(['user', 'payments'])->latest();

        if ($k = $r->q) {
            $q->where(fn ($w) => $w->where('order_number', 'like', "%$k%")
                ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$k%")->orWhere('email', 'like', "%$k%")));
        }
        if ($r->status) $q->where('status', $r->status);
        if ($r->payment) $q->whereHas('payments', fn ($p) => $p->where('status', $r->payment));
        if ($r->date === 'today') $q->whereDate('created_at', today());
        if ($r->date === '7') $q->where('created_at', '>=', now()->subDays(6)->startOfDay());
        if ($r->date === '30') $q->where('created_at', '>=', now()->subDays(29)->startOfDay());

        return view('admin.orders.index', [
            'orders' => $q->paginate(8)->withQueryString(),
            'counts' => Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderAddress', 'items', 'payments', 'shipment']);

        return view('admin.orders.show', ['order' => $order, 'statuses' => self::STATUSES]);
    }

    public function updateStatus(Request $r, Order $order)
    {
        $data = $r->validate(['status' => ['required', 'in:' . implode(',', array_keys(self::STATUSES))]]);

        $order->update([
            'status' => $data['status'],
            'cancelled_at' => $data['status'] === 'cancelled' ? ($order->cancelled_at ?? now()) : null,
        ]);

        return back()->with('ok', 'Status pesanan diubah menjadi ' . self::STATUSES[$data['status']] . '.');
    }

    public function storeShipment(Request $r, Order $order)
    {
        $data = $r->validate([
            'courier_name' => ['required', 'max:100'],
            'service_code' => ['nullable', 'max:50'],
            'tracking_number' => ['nullable', 'max:100'],
        ], [], ['courier_name' => 'layanan pengiriman']);

        Shipment::updateOrCreate(['order_id' => $order->id], [
            'courier_name' => $data['courier_name'],
            'courier_code' => Str::slug($data['courier_name']),
            'service_code' => $data['service_code'] ?? null,
            'tracking_number' => $data['tracking_number'] ?? null,
            'status' => 'ready to ship',
        ]);

        if ($order->status === 'pending') $order->update(['status' => 'processing']);

        return redirect()->route('admin.orders.show', $order)->with('ok', 'Data pengiriman disimpan.');
    }
}

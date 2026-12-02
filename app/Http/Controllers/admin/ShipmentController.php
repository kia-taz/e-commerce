<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shipment;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public const STATUSES = ['pending' => 'Pending', 'ready to ship' => 'Siap Dikirim', 'shipped' => 'Dikirim', 'in transit' => 'Dalam Perjalanan', 'delivered' => 'Terkirim', 'failed' => 'Gagal', 'returned' => 'Dikembalikan', 'cancelled' => 'Dibatalkan'];

    public function index(Request $r)
    {
        $q = Shipment::with('order')->latest();
        if ($k = $r->q) {
            $q->where(fn ($w) => $w->where('tracking_number', 'like', "%$k%")
                ->orWhereHas('order', fn ($o) => $o->where('order_number', 'like', "%$k%")));
        }
        if ($r->status) $q->where('status', $r->status);
        if ($r->service) $q->where('courier_name', $r->service);

        return view('admin.shipments.index', [
            'shipments' => $q->paginate(8)->withQueryString(),
            'counts' => Shipment::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'services' => Shipment::selectRaw('courier_name, count(*) as c')->groupBy('courier_name')->orderBy('courier_name')->pluck('c', 'courier_name'),
        ]);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('order.user', 'order.orderAddress');

        return view('admin.shipments.show', ['shipment' => $shipment, 'statuses' => self::STATUSES]);
    }

    public function update(Request $r, Shipment $shipment)
    {
        $data = $r->validate([
            'courier_name' => ['required', 'max:100'],
            'service_code' => ['nullable', 'max:50'],
            'tracking_number' => ['nullable', 'max:100'],
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUSES))],
        ], [], ['courier_name' => 'layanan pengiriman']);

        $data['courier_code'] = Str::slug($data['courier_name']);
        if (in_array($data['status'], ['shipped', 'in transit', 'delivered']) && ! $shipment->shipped_at) {
            $data['shipped_at'] = now();
        }
        if ($data['status'] === 'delivered' && ! $shipment->delivered_at) {
            $data['delivered_at'] = now();
        }
        $shipment->update($data);

        // Sinkronkan status pesanan
        if ($shipment->order) {
            if (in_array($data['status'], ['shipped', 'in transit'])) $shipment->order->update(['status' => 'shipped']);
            if ($data['status'] === 'delivered') $shipment->order->update(['status' => 'completed']);
        }

        return back()->with('ok', 'Data pengiriman diperbarui.');
    }
}

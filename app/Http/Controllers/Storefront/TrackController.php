<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function show(Request $request): View
    {
        $number = strtoupper(trim((string) $request->query('nomor', '')));
        $email = strtolower(trim((string) $request->query('email', '')));
        $order = null;
        $searched = $number !== '' || $email !== '';

        if ($number !== '' && $email !== '') {
            $order = Order::with(['items', 'orderAddress', 'payments', 'shipment'])
                ->where('order_number', $number)
                ->whereHas('user', fn ($q) => $q->where('email', $email))
                ->first();
        }

        return view('storefront.track', compact('order', 'number', 'email', 'searched'));
    }
}

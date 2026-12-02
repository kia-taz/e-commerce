<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RefundController extends Controller
{
    public function store(Request $request, Order $order, RefundService $refunds): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        $data = $request->validate([
            'reason' => ['required', Rule::in(config('refund.reasons'))],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'reason.required' => 'Pilih alasan refund dulu ya.',
            'reason.in' => 'Alasan refund tidak dikenal.',
        ]);

        $refunds->request($order, $request->user()->id, $data['reason'], $data['note'] ?? null);

        return redirect()->route('orders.show', $order->order_number)
            ->with('status', 'Permintaan refund terkirim. Kami akan memprosesnya secepatnya.');
    }
}
